<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc\PaymentOptions;

/**
 * Account credit and saved cards that can pay a 10DLC registration fee (the active organization; any organization for reviewers)
*/
class PaymentOptionsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $organizationId Reviewers only: the organization that will pay. Everyone else gets their active organization.
    */
    public ?string $organizationId = null;
    
    /**
     * Instantiates a new PaymentOptionsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $organizationId Reviewers only: the organization that will pay. Everyone else gets their active organization.
    */
    public function __construct(?string $organizationId = null) {
        $this->organizationId = $organizationId;
    }

}
