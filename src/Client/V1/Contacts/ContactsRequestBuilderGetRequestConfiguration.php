<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ContactsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ContactsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ContactsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ContactsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ContactsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ContactsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ContactsRequestBuilderGetQueryParameters.
     * @param string|null $contactPhone Exact E.164 phone match against the contact primary phone. Distinct from `search`, which matches the number as a substring alongside name and email — a caller looking up who owns a number needs the exact one.
     * @param string|null $createdBy Filter by the user who created the contact
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param string|null $faxPhone Exact E.164 match against the contact fax number (ADR 0406 decision 11).
     * @param string|null $filterId Saved contact view to apply (ADR 0694 decision 3): a saved view id of refType `contact`
     * @param bool|null $hotLeads The Hot leads list (ADR 0736): only contacts scored hot, highest score first. Customers are left out unless the scoring settings include them.
     * @param string|null $ids Only these contacts, as a comma-separated list of up to 100 ids: the scores of the people on a page of leads, applications or conversations
     * @param float|null $limit Items per page
     * @param string|null $ownerUserId Owner filter (ADR 0694 decision 1): a member id, `me` for the caller, or `none` for contacts with no owner
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @return ContactsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $contactPhone = null, ?string $createdBy = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $faxPhone = null, ?string $filterId = null, ?bool $hotLeads = null, ?string $ids = null, ?float $limit = null, ?string $ownerUserId = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null): ContactsRequestBuilderGetQueryParameters {
        return new ContactsRequestBuilderGetQueryParameters($contactPhone, $createdBy, $dateFrom, $dateTo, $faxPhone, $filterId, $hotLeads, $ids, $limit, $ownerUserId, $page, $search, $sortBy, $sortOrder);
    }

}
