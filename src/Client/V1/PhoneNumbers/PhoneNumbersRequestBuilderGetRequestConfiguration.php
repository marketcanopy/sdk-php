<?php

namespace MarketCanopy\Sdk\Client\V1\PhoneNumbers;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PhoneNumbersRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PhoneNumbersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PhoneNumbersRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PhoneNumbersRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PhoneNumbersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PhoneNumbersRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PhoneNumbersRequestBuilderGetQueryParameters.
     * @param GetCapabilityQueryParameterType|null $capability Require this capability to be enabled. `smsOutbound` matches a number cleared for either outbound service.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param array<string>|null $ids Filter to a specific set of phone-number IDs. Accepts CSV or repeatable query params. Exists so a picker can hydrate a known selection in one request instead of one detail request per id.
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param bool|null $parked When true, return only numbers in the parked pool — no `voipDestination` at all, or one of type `park`. These are the numbers free to be assigned somewhere, so this is what an assignment picker should list. Deliberately matches the rule `UsersService.setWorkNumber` enforces, so a number a picker offers is a number the write will accept.
     * @param string|null $search Search e164 or label
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status Filter by lifecycle status
     * @param GetTypeQueryParameterType|null $type 
     * @return PhoneNumbersRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetCapabilityQueryParameterType $capability = null, ?string $dateFrom = null, ?string $dateTo = null, ?array $ids = null, ?float $limit = null, ?float $page = null, ?bool $parked = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null, ?GetTypeQueryParameterType $type = null): PhoneNumbersRequestBuilderGetQueryParameters {
        return new PhoneNumbersRequestBuilderGetQueryParameters($capability, $dateFrom, $dateTo, $ids, $limit, $page, $parked, $search, $sortBy, $sortOrder, $status, $type);
    }

}
