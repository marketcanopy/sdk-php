<?php

namespace MarketCanopy\Sdk\Client\V1\Policies\Item\Payments;

use MarketCanopy\Sdk\Client\Models\PaymentTransactionsPopulateParam;
use MarketCanopy\Sdk\Client\Models\PaymentTransactionStatus;

/**
 * Requires the API key permission `payments.get`.
*/
class PaymentsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $customerId Filter by customer ID
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var string|null $fromDate Filter transactions from this date (ISO)
    */
    public ?string $fromDate = null;
    
    /**
     * @var bool|null $includeSuperseded Include transactions in the "superseded" status. Defaults to false (excluded).
    */
    public ?bool $includeSuperseded = null;
    
    /**
     * @var string|null $invoiceId Every payment of one invoice: payments collected against it and the payment it was raised for (a plan charge, a store order, a top-up), plus their refunds. Overrides refType/refId.
    */
    public ?string $invoiceId = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var float|null $maxAmount Maximum amount (smallest unit)
    */
    public ?float $maxAmount = null;
    
    /**
     * @var float|null $minAmount Minimum amount (smallest unit)
    */
    public ?float $minAmount = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var array<PaymentTransactionsPopulateParam> $populate Repeatable relations to populate. Example: ?populate=refId
    */
    public array $populate;
    
    /**
     * @var string|null $provider Filter by provider
    */
    public ?string $provider = null;
    
    /**
     * @var string|null $providerTransactionId Filter by provider's transaction ID
    */
    public ?string $providerTransactionId = null;
    
    /**
     * @var string|null $search Search query
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sortBy Sort field
    */
    public ?string $sortBy = null;
    
    /**
     * @var GetSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public ?GetSortOrderQueryParameterType $sortOrder = null;
    
    /**
     * @var GetStatusQueryParameterType|null $status 
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * @var array<PaymentTransactionStatus> $statuses Filter by multiple statuses (repeatable or comma-separated)
    */
    public array $statuses;
    
    /**
     * @var string|null $toDate Filter transactions to this date (ISO)
    */
    public ?string $toDate = null;
    
    /**
     * @var GetTypeQueryParameterType|null $type 
    */
    public ?GetTypeQueryParameterType $type = null;
    
    /**
     * Instantiates a new PaymentsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $customerId Filter by customer ID
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param string|null $fromDate Filter transactions from this date (ISO)
     * @param bool|null $includeSuperseded Include transactions in the "superseded" status. Defaults to false (excluded).
     * @param string|null $invoiceId Every payment of one invoice: payments collected against it and the payment it was raised for (a plan charge, a store order, a top-up), plus their refunds. Overrides refType/refId.
     * @param float|null $limit Items per page
     * @param float|null $maxAmount Maximum amount (smallest unit)
     * @param float|null $minAmount Minimum amount (smallest unit)
     * @param float|null $page Page number (1-indexed)
     * @param array<PaymentTransactionsPopulateParam>|null $populate Repeatable relations to populate. Example: ?populate=refId
     * @param string|null $provider Filter by provider
     * @param string|null $providerTransactionId Filter by provider's transaction ID
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
     * @param array<PaymentTransactionStatus>|null $statuses Filter by multiple statuses (repeatable or comma-separated)
     * @param string|null $toDate Filter transactions to this date (ISO)
     * @param GetTypeQueryParameterType|null $type 
    */
    public function __construct(?string $customerId = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $fromDate = null, ?bool $includeSuperseded = null, ?string $invoiceId = null, ?float $limit = null, ?float $maxAmount = null, ?float $minAmount = null, ?float $page = null, ?array $populate = null, ?string $provider = null, ?string $providerTransactionId = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null, ?array $statuses = null, ?string $toDate = null, ?GetTypeQueryParameterType $type = null) {
        $this->customerId = $customerId;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->fromDate = $fromDate;
        $this->includeSuperseded = $includeSuperseded;
        $this->invoiceId = $invoiceId;
        $this->limit = $limit;
        $this->maxAmount = $maxAmount;
        $this->minAmount = $minAmount;
        $this->page = $page;
        $this->populate = $populate?? [];
        $this->provider = $provider;
        $this->providerTransactionId = $providerTransactionId;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
        $this->statuses = $statuses?? [];
        $this->toDate = $toDate;
        $this->type = $type;
    }

}
