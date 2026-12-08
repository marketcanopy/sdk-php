<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Numbers\Search;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class SearchRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var SearchRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?SearchRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new SearchRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param SearchRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?SearchRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new SearchRequestBuilderGetQueryParameters.
     * @param bool|null $addressRequirementNone Only numbers with no carrier address registration required
     * @param string|null $areaCode Area / NPA code to filter by
     * @param string|null $city Carrier city name to narrow to
     * @param string|null $contains Digits the number must contain
     * @param string|null $country ISO 3166-1 alpha-2 country code
     * @param bool|null $emergencyOnly Only numbers the carrier can attach emergency service to
     * @param string|null $exchange NANP exchange (NXX); only meaningful alongside areaCode
     * @param bool|null $fax Require fax (T.38) capability
     * @param bool|null $includedOnly Only numbers the organization's plans would include (ADR 0443); none once no included slot is left
     * @param float|null $limit Maximum results to return
     * @param GetMatchModeQueryParameterType|null $matchMode Where `contains` must match within the number
     * @param bool|null $mms Require MMS capability
     * @param string|null $provider Restrict the search to one carrier by Provider-catalog slug
     * @param string|null $region Carrier region/state to narrow to. Accepts the full name (`Oregon`) or a US two-letter code (`OR`).
     * @param bool|null $smsInbound Require inbound SMS capability
     * @param bool|null $smsOutboundA2p Require outbound A2P (application-to-person) SMS capability
     * @param bool|null $smsOutboundP2p Require outbound P2P (person-to-person) SMS capability
     * @param GetTypeQueryParameterType|null $type 
     * @param bool|null $voice Require voice capability
     * @return SearchRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?bool $addressRequirementNone = null, ?string $areaCode = null, ?string $city = null, ?string $contains = null, ?string $country = null, ?bool $emergencyOnly = null, ?string $exchange = null, ?bool $fax = null, ?bool $includedOnly = null, ?float $limit = null, ?GetMatchModeQueryParameterType $matchMode = null, ?bool $mms = null, ?string $provider = null, ?string $region = null, ?bool $smsInbound = null, ?bool $smsOutboundA2p = null, ?bool $smsOutboundP2p = null, ?GetTypeQueryParameterType $type = null, ?bool $voice = null): SearchRequestBuilderGetQueryParameters {
        return new SearchRequestBuilderGetQueryParameters($addressRequirementNone, $areaCode, $city, $contains, $country, $emergencyOnly, $exchange, $fax, $includedOnly, $limit, $matchMode, $mms, $provider, $region, $smsInbound, $smsOutboundA2p, $smsOutboundP2p, $type, $voice);
    }

}
