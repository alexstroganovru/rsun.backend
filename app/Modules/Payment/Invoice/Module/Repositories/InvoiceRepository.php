<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Payment\Invoice\Module\Data\Invoice\ChangeStatusInvoiceData;
use Payment\Invoice\Module\Data\Invoice\CreateInvoiceData;
use Payment\Invoice\Module\Data\Invoice\Log\ChangeStatusInvoiceLogData;
use Payment\Invoice\Module\Data\Invoice\Log\UpdateInvoiceLogData;
use Payment\Invoice\Module\Data\Invoice\UpdateInvoiceData;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Enums\InvoiceLogTypeEnum;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;
use Payment\Invoice\Module\Exceptions\Entity\Invoice\InvoiceNotChangeStatus;
use Payment\Invoice\Module\Exceptions\Entity\Invoice\InvoiceNotCreated;
use Payment\Invoice\Module\Exceptions\Entity\Invoice\InvoiceNotDeleted;
use Payment\Invoice\Module\Exceptions\Entity\Invoice\InvoiceNotFound;
use Payment\Invoice\Module\Exceptions\Entity\Invoice\InvoiceNotUpdated;
use Payment\Invoice\Module\Repositories\Contracts\InvoiceItemRepositoryContract;
use Payment\Invoice\Module\Repositories\Contracts\InvoiceRepositoryContract;
use Throwable;

final readonly class InvoiceRepository extends AbstractRepository implements InvoiceRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public InvoiceItemRepositoryContract $item,
    ) {
        $this->defaultRelationships = [InvoiceDictionary::RELATIONSHIP_ITEM_LIST];
    }

    public function item(): InvoiceItemRepositoryContract
    {
        return $this->item;
    }

    // ---

    public function existsById(string $invoiceId): bool
    {
        return Invoice::query()->whereKey($invoiceId)->exists();
    }

    public function findById(string $invoiceId): Invoice
    {
        return Invoice::query()->whereKey($invoiceId)->first() ?? throw new InvoiceNotFound();
    }

    public function load(Invoice $invoice, string|array $relationship = []): Invoice
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = collect($relationship)->map(static fn (string $element) => mb_trim($element))->all();

        $invoice->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $invoice;
    }

    public function fresh(Invoice $invoice): Invoice
    {
        return $invoice->fresh();
    }

    public function create(CreateInvoiceData $data): Invoice
    {
        try {
            return DB::transaction(static function () use ($data): Invoice {
                /** @var Invoice $invoice */
                $invoice = Invoice::query()->create($data->toArray());

                $invoice->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => InvoiceLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $invoice;
            });
        } catch (Throwable $e) {
            report($e);
            throw new InvoiceNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Invoice $invoice, UpdateInvoiceData $data): void
    {
        try {
            DB::transaction(static function () use ($invoice, $data): void {
                $invoice->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => InvoiceLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateInvoiceLogData::from(['new_data' => $data]),
                ]);

                $invoice->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new InvoiceNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Invoice $invoice): void
    {
        try {
            DB::transaction(static function () use ($invoice): void {
                $invoice->logList()->create([ModelDictionary::FIELD_LOG_TYPE => InvoiceLogTypeEnum::DELETE]);
                $invoice->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new InvoiceNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(Invoice $invoice, ChangeStatusInvoiceData $data): void
    {
        try {
            DB::transaction(static function () use ($invoice, $data): void {
                $invoice->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => InvoiceLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusInvoiceLogData::from([
                        'old_status' => $invoice->{InvoiceDictionary::FIELD_STATUS} ?? InvoiceStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $invoice->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $invoice->forceFill([InvoiceDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new InvoiceNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
