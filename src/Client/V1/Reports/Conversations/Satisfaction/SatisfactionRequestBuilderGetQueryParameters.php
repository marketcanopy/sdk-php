<?php

namespace MarketCanopy\Sdk\Client\V1\Reports\Conversations\Satisfaction;

/**
 * ADR 0681. `maxScore` keeps the conversations whose rating or AI score is at most that value.Requires the API key permission `reports.get`.
*/
class SatisfactionRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $from Inclusive lower bound on when the conversation opened. An ISO instant, or `YYYY-MM-DD` in the report timezone.
    */
    public ?string $from = null;
    
    /**
     * @var float|null $limit 
    */
    public ?float $limit = null;
    
    /**
     * @var float|null $maxScore Only conversations whose rating or AI score is at most this value.
    */
    public ?float $maxScore = null;
    
    /**
     * @var float|null $page 
    */
    public ?float $page = null;
    
    /**
     * @var string|null $timezone IANA timezone
    */
    public ?string $timezone = null;
    
    /**
     * @var string|null $to EXCLUSIVE upper bound, same forms.
    */
    public ?string $to = null;
    
    /**
     * Instantiates a new SatisfactionRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $from Inclusive lower bound on when the conversation opened. An ISO instant, or `YYYY-MM-DD` in the report timezone.
     * @param float|null $limit 
     * @param float|null $maxScore Only conversations whose rating or AI score is at most this value.
     * @param float|null $page 
     * @param string|null $timezone IANA timezone
     * @param string|null $to EXCLUSIVE upper bound, same forms.
    */
    public function __construct(?string $from = null, ?float $limit = null, ?float $maxScore = null, ?float $page = null, ?string $timezone = null, ?string $to = null) {
        $this->from = $from;
        $this->limit = $limit;
        $this->maxScore = $maxScore;
        $this->page = $page;
        $this->timezone = $timezone;
        $this->to = $to;
    }

}
