$(function () {

    //SVG Fallback
    if (!Modernizr.svg) {
        $("img[src*='svg']").attr("src", () => $(this).attr("src").replace(".svg", ".png"));
    }

    if ($('*').is('#search')) {
        $('#search').on('keyup', function () {
            if ($(this).val().length > 0) {
                $(this).parents('.js-search-toggle').addClass('showClearSearch');
                return;
            }
            $(this).parent().removeClass('showClearSearch');
        });

        $(this).on('click', '.js-search-clear', function (e) {
            let input = $(this).siblings('input'), val = input.val(), length = val.length;

            let intervalId = setInterval(function () {
                val = val.substring(0, length--);
                input.val(val);

                length < 0 && clearInterval(intervalId);
            }, 25);

            $(this).parents('.js-search-toggle').removeClass('showClearSearch');

            e.preventDefault();
        });
    }


    $(this).on('click', '.js-baseMenu-toggle', function (e) {
        $('body').toggleClass('showBaseMenu');

        e.preventDefault();
    });

    $(this).on('click', '.js-search-toggle', function (e) {
        // TODO: show search modal

        e.preventDefault();
    });

    $(this).on('click', '.js-callback-toggle', function (e) {
        // TODO: show callback modal

        e.preventDefault();
    });

    $(this).on('click', '.js-minBasket-list-toggle', function (e) {
        $(this).prev('div').toggle();
        $(this).toggleClass('isActive');

        e.preventDefault();
    });


    $(this).on('click', '.js-aside-menu-toggle', function (e) {
        let li = $(this).parents('li');

        if (li.hasClass('isActive')) {
            li.removeClass('isActive');
            e.preventDefault();
            return;
        }

        li.parents('menu').children('.isActive').removeClass('isActive');
        li.addClass('isActive');

        e.preventDefault();
    });


    $(this).on('click', '.js-product-wrap-toggle', function (e) {
        $(this).parents('.js-product').toggleClass('showSecondWrap');

        e.preventDefault();
    });


    $(this).on('click', '.js-product-tabs ul li a', function (e) {
        let tabs = $(this).parents('.js-product-tabs'),
            menu = tabs.find('.product-tab-menu'),
            link = $(this).parent(),
            linkIndex = link.index(),
            content = tabs.find('.product-tab-content'),
            tab = content.find('.isActive'),
            tabIndex = tab.index();

        if (linkIndex === tabIndex) {
            e.preventDefault();
            return;
        }

        menu.children('.isActive').removeClass('isActive');
        link.addClass('isActive');

        tab.addClass('isActive');
        content.children('.isActive').removeClass('isActive');
        content.children().eq(linkIndex).addClass('isActive');

        e.preventDefault();
    });


    // $(".js-basket-inner"); // Блок мини-корзины toggleClass('.isActive');

    // $(".js-basket-total-count"); // Количество товаров в корзине
    // $(".js-basket-total-discount"); // Общая сумма скидки на корзину
    // $(".js-basket-total-amount"); // Общая сумма товаров в корзине
    // $(".js-basket-total-weight"); // Общий вес товаров  в корзине

    // $(".js-delivery-amount-specify"); // Уточнить стоимость доставки

    // $(".js-basket-send"); // Отправить корзину

    // $(".js-product-total-amount"); // Общая сумма товара
    // $(".js-product-text-count"); // Количество товара
    // $(".js-product-field-count"); // Поле количество товара

    // $(".js-product-delete"); // Удалить товар


    $(this).on('click', '.js-product-toBasket', function (e) {
        // TODO: add product to basket

        // --- REMOVE ---

        let parents = $(this).parents('.js-product'),
            minimal = parseInt($(this).data('minimal') || 1);

        parents.addClass('isActive');
        parents.find('.js-product-text-count').eq(0).text(minimal);
        e.preventDefault();
    });
    $(this).on('click', '.js-product-toBasket-clone',
        () => $(this).parents('.js-product').find('.js-product-toBasket').click()
    );

    $(this).on('click', '.js-product-increment', function (e) {
        // TODO: increment product

        // --- REMOVE ---

        let parents = $(this).parents('.js-product'),
            minimal = parseInt($(this).data('minimal') || 1);
        let val = parseInt(parents.find('.js-product-text-count').eq(0).text())

        parents.addClass('isActive');
        parents.find('.js-product-text-count').eq(0).text(val + minimal);

        e.preventDefault();
    });
    $(this).on('click', '.js-product-increment-clone',
        () => $(this).parents('.js-product').find('.js-product-increment').click()
    );

    $(this).on('click', '.js-product-decrement', function (e) {
        // TODO: decrement product

        // --- REMOVE ---

        let parents = $(this).parents('.js-product'),
            minimal = parseInt($(this).data('minimal') || 1);
        let val = parseInt(parents.find('.js-product-text-count').eq(0).text())

        if (val <= minimal) {
            parents.removeClass('isActive');
        } else {
            parents.addClass('isActive');
        }

        if (val > 0) {
            parents.find('.js-product-text-count').eq(0).text(val - minimal);
        }
        e.preventDefault();
    });
    $(this).on('click', '.js-product-decrement-clone',
        () => $(this).parents('.js-product').find('.js-product-decrement').click()
    );

    $(this).on('click', '.productBasket-form .js-product-delete', function (e) {
        // TODO: remove product from basket

        // --- REMOVE ---

        let parents = $(this).parents('.js-product');

        parents.removeClass('isActive');
        parents.find('.js-product').removeClass('isActive');
        parents.find('.js-product-text-count').text(0);

        e.preventDefault();
    });

    $(this).on('click', '.subProductBasket-form .js-product-delete', function (e) {
        // TODO: remove sub product from basket

        // --- REMOVE ---

        let parents = $(this).parents('.js-product');

        parents.removeClass('isActive');
        parents.eq(0).find('.js-product-text-count').text(0);

        e.preventDefault();
    });


    $(this).on('click', '.js-basket-tabs ul li a', function (e) {
        let tabs = $(this).parents('.js-basket-tabs'),
            menu = tabs.find('.basket-form-tab-menu'),
            link = $(this).parent(),
            linkIndex = link.index(),
            content = tabs.find('.basket-form-tab-content'),
            tab = content.find('.isActive'),
            tabIndex = tab.index();

        if (linkIndex === tabIndex) {
            e.preventDefault();
            return;
        }

        menu.children('.isActive').removeClass('isActive');
        link.addClass('isActive');

        tab.addClass('isActive');
        content.children('.isActive').removeClass('isActive');
        content.children().eq(linkIndex).addClass('isActive');

        e.preventDefault();
    });

    $(this).on('click', '.js-basket-alert-close', function (e) {
        $(this).parents('.basketAlert').remove();

        e.preventDefault();
    });


    let stickySettings = (position = 'bottom') => ({
        noStyles: true,
        useStickyClasses: true,
        verticalPosition: position,
        parentClass: 'js-sticky-parent',
        customStickyChangeNumber: 0,
    });

    if ($('*').is('.js-flyBasket-sticky')) {
        stickybits('.js-flyBasket-sticky', stickySettings('bottom'));
    }

    if ($('*').is('.js-basketAside-sticky')) {
        stickybits('.js-basketAside-sticky', stickySettings('top'));
    }
});

document.addEventListener('scroll', function () {
    const body = document.querySelector('body');
    const scrollThreshold = 32; // Уровень прокрутки, при котором меняется класс

    if (window.scrollY > scrollThreshold) {
        body.classList.add('minHeader');
    } else {
        body.classList.remove('minHeader');
    }
});
