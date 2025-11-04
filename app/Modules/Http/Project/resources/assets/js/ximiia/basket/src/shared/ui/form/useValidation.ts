import {type MaybeRefOrGetter, ref, toValue, watch} from 'vue';
import {get, groupBy} from 'lodash-es';
import {z, type ZodTypeAny} from 'zod';


export default function <
  T extends ZodTypeAny,
  U = Record<string, unknown>,
  V = Record<string, z.ZodIssue[]>
>(schema: T, data: MaybeRefOrGetter<U>, options?: { mode: 'eager' | 'lazy' }) {
  const opts = Object.assign({}, { mode: 'lazy' }, options);

  const isValid = ref(true);

  let unwatch: null | (() => void) = null;

  const errors = ref<V | null>(null);


  const getError = (path: string) => get(errors.value, `${path}.0.message`);

  const clearErrors = () => {
    errors.value = null;
  };

  const validationWatch = () => {
    if (unwatch !== null) return

    unwatch = watch(
      () => toValue(data),
      async () => {
        await validate();
      },
      { deep: true }
    );
  };

  const validate = async () => {
    clearErrors();

    const result = await schema.safeParseAsync(toValue(data));

    isValid.value = result.success;

    if (!result.success) {
      errors.value = groupBy(
        result.error.issues.map(issue => ({
          ...issue,
          path: issue.path.join('.'),
        })),
        'path'
      );

      validationWatch();
    }

    return errors;
  };

  const scrollToError = (selector = '.isError', options = { offset: 0 }) => {
    const element = document.querySelector(selector);

    if (element) {
      const topOffset =
        element.getBoundingClientRect().top -
        document.body.getBoundingClientRect().top -
        options.offset;

      window.scrollTo({
        behavior: 'smooth',
        top: topOffset,
      });
    }
  };

  if (opts.mode === 'eager') {
    validationWatch();
  }

  return { validate, errors, isValid, clearErrors, getError, scrollToError };
}
