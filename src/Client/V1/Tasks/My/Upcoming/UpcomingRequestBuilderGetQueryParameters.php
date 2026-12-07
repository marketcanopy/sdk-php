<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks\My\Upcoming;

/**
 * Returns the calling user's upcoming tasks in due-date order, for the dashboard list. Returns task records, unlike my-counts which returns totals.Requires the API key permission `tasks.get`.
*/
class UpcomingRequestBuilderGetQueryParameters 
{
    /**
     * @var float|null $limit 
    */
    public ?float $limit = null;
    
    /**
     * Instantiates a new UpcomingRequestBuilderGetQueryParameters and sets the default values.
     * @param float|null $limit 
    */
    public function __construct(?float $limit = null) {
        $this->limit = $limit;
    }

}
