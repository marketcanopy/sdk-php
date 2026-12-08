<?php

namespace MarketCanopy\Sdk\Client\V1\Policies\Item\Payments;

use MarketCanopy\Sdk\Client\Models\PaymentTransactionsPopulateParam;
use MarketCanopy\Sdk\Client\Models\PaymentTransactionStatus;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PaymentsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PaymentsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PaymentsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PaymentsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PaymentsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PaymentsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PaymentsRequestBuilderGetQueryParameters.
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
     * @return PaymentsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $customerId = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $fromDate = null, ?bool $includeSuperseded = null, ?string $invoiceId = null, ?float $limit = null, ?float $maxAmount = null, ?float $minAmount = null, ?float $page = null, ?array $populate = null, ?string $provider = null, ?string $providerTransactionId = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null, ?array $statuses = null, ?string $toDate = null, ?GetTypeQueryParameterType $type = null): PaymentsRequestBuilderGetQueryParameters {
        return new PaymentsRequestBuilderGetQueryParameters($customerId, $dateFrom, $dateTo, $fromDate, $includeSuperseded, $invoiceId, $limit, $maxAmount, $minAmount, $page, $populate, $provider, $providerTransactionId, $search, $sortBy, $sortOrder, $status, $statuses, $toDate, $type);
    }

}
