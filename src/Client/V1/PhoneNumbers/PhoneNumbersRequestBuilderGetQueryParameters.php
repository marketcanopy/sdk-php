<?php

namespace MarketCanopy\Sdk\Client\V1\PhoneNumbers;

/**
 * Requires the API key permission `phone_numbers.get`.
*/
class PhoneNumbersRequestBuilderGetQueryParameters 
{
    /**
     * @var GetCapabilityQueryParameterType|null $capability Require this capability to be enabled. `smsOutbound` matches a number cleared for either outbound service.
    */
    public ?GetCapabilityQueryParameterType $capability = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var array<string>|null $ids Filter to a specific set of phone-number IDs. Accepts CSV or repeatable query params. Exists so a picker can hydrate a known selection in one request instead of one detail request per id.
    */
    public ?array $ids = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var bool|null $parked When true, return only numbers in the parked pool — no `voipDestination` at all, or one of type `park`. These are the numbers free to be assigned somewhere, so this is what an assignment picker should list. Deliberately matches the rule `UsersService.setWorkNumber` enforces, so a number a picker offers is a number the write will accept.
    */
    public ?bool $parked = null;
    
    /**
     * @var string|null $search Search e164 or label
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
     * @var GetStatusQueryParameterType|null $status Filter by lifecycle status
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * @var GetTypeQueryParameterType|null $type 
    */
    public ?GetTypeQueryParameterType $type = null;
    
    /**
     * Instantiates a new PhoneNumbersRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?GetCapabilityQueryParameterType $capability = null, ?string $dateFrom = null, ?string $dateTo = null, ?array $ids = null, ?float $limit = null, ?float $page = null, ?bool $parked = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null, ?GetTypeQueryParameterType $type = null) {
        $this->capability = $capability;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->ids = $ids;
        $this->limit = $limit;
        $this->page = $page;
        $this->parked = $parked;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
        $this->type = $type;
    }

}
