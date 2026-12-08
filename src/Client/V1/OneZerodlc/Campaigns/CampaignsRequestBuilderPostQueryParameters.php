<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc\Campaigns;

/**
 * Create a campaign on a registered brand and submit it (charges the vetting fee and first month to `payment`), or save a draft
*/
class CampaignsRequestBuilderPostQueryParameters 
{
    /**
     * @var bool|null $draft Save as a draft without submitting (no fee, no completeness check)
    */
    public ?bool $draft = null;
    
    /**
     * Instantiates a new CampaignsRequestBuilderPostQueryParameters and sets the default values.
     * @param bool|null $draft Save as a draft without submitting (no fee, no completeness check)
    */
    public function __construct(?bool $draft = null) {
        $this->draft = $draft;
    }

}
