<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Numbers\Search;

/**
 * Requires the API key permission `phone_numbers.get`.
*/
class SearchRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $addressRequirementNone Only numbers with no carrier address registration required
    */
    public ?bool $addressRequirementNone = null;
    
    /**
     * @var string|null $areaCode Area / NPA code to filter by
    */
    public ?string $areaCode = null;
    
    /**
     * @var string|null $city Carrier city name to narrow to
    */
    public ?string $city = null;
    
    /**
     * @var string|null $contains Digits the number must contain
    */
    public ?string $contains = null;
    
    /**
     * @var string|null $country ISO 3166-1 alpha-2 country code
    */
    public ?string $country = null;
    
    /**
     * @var bool|null $emergencyOnly Only numbers the carrier can attach emergency service to
    */
    public ?bool $emergencyOnly = null;
    
    /**
     * @var string|null $exchange NANP exchange (NXX); only meaningful alongside areaCode
    */
    public ?string $exchange = null;
    
    /**
     * @var bool|null $fax Require fax (T.38) capability
    */
    public ?bool $fax = null;
    
    /**
     * @var bool|null $includedOnly Only numbers the organization's plans would include (ADR 0443); none once no included slot is left
    */
    public ?bool $includedOnly = null;
    
    /**
     * @var float|null $limit Maximum results to return
    */
    public ?float $limit = null;
    
    /**
     * @var GetMatchModeQueryParameterType|null $matchMode Where `contains` must match within the number
    */
    public ?GetMatchModeQueryParameterType $matchMode = null;
    
    /**
     * @var bool|null $mms Require MMS capability
    */
    public ?bool $mms = null;
    
    /**
     * @var string|null $provider Restrict the search to one carrier by Provider-catalog slug
    */
    public ?string $provider = null;
    
    /**
     * @var string|null $region Carrier region/state to narrow to. Accepts the full name (`Oregon`) or a US two-letter code (`OR`).
    */
    public ?string $region = null;
    
    /**
     * @var bool|null $smsInbound Require inbound SMS capability
    */
    public ?bool $smsInbound = null;
    
    /**
     * @var bool|null $smsOutboundA2p Require outbound A2P (application-to-person) SMS capability
    */
    public ?bool $smsOutboundA2p = null;
    
    /**
     * @var bool|null $smsOutboundP2p Require outbound P2P (person-to-person) SMS capability
    */
    public ?bool $smsOutboundP2p = null;
    
    /**
     * @var GetTypeQueryParameterType|null $type 
    */
    public ?GetTypeQueryParameterType $type = null;
    
    /**
     * @var bool|null $voice Require voice capability
    */
    public ?bool $voice = null;
    
    /**
     * Instantiates a new SearchRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?bool $addressRequirementNone = null, ?string $areaCode = null, ?string $city = null, ?string $contains = null, ?string $country = null, ?bool $emergencyOnly = null, ?string $exchange = null, ?bool $fax = null, ?bool $includedOnly = null, ?float $limit = null, ?GetMatchModeQueryParameterType $matchMode = null, ?bool $mms = null, ?string $provider = null, ?string $region = null, ?bool $smsInbound = null, ?bool $smsOutboundA2p = null, ?bool $smsOutboundP2p = null, ?GetTypeQueryParameterType $type = null, ?bool $voice = null) {
        $this->addressRequirementNone = $addressRequirementNone;
        $this->areaCode = $areaCode;
        $this->city = $city;
        $this->contains = $contains;
        $this->country = $country;
        $this->emergencyOnly = $emergencyOnly;
        $this->exchange = $exchange;
        $this->fax = $fax;
        $this->includedOnly = $includedOnly;
        $this->limit = $limit;
        $this->matchMode = $matchMode;
        $this->mms = $mms;
        $this->provider = $provider;
        $this->region = $region;
        $this->smsInbound = $smsInbound;
        $this->smsOutboundA2p = $smsOutboundA2p;
        $this->smsOutboundP2p = $smsOutboundP2p;
        $this->type = $type;
        $this->voice = $voice;
    }

}
