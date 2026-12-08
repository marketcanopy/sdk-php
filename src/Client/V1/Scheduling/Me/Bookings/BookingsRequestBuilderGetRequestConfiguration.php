<?php

namespace MarketCanopy\Sdk\Client\V1\Scheduling\Me\Bookings;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class BookingsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var BookingsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?BookingsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new BookingsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param BookingsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?BookingsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new BookingsRequestBuilderGetQueryParameters.
     * @param string|null $afterStart Only bookings starting at or after this instant
     * @param string|null $attendeeEmail Filter by an attendee's email
     * @param string|null $attendeeName Filter by an attendee's name
     * @param string|null $beforeEnd Only bookings ending at or before this instant
     * @param string|null $bookingUid Filter by booking UID
     * @param float|null $eventTypeId Filter by Cal's event type ID
     * @param GetStatusQueryParameterType|null $status 
     * @param float|null $take Maximum bookings to return
     * @return BookingsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $afterStart = null, ?string $attendeeEmail = null, ?string $attendeeName = null, ?string $beforeEnd = null, ?string $bookingUid = null, ?float $eventTypeId = null, ?GetStatusQueryParameterType $status = null, ?float $take = null): BookingsRequestBuilderGetQueryParameters {
        return new BookingsRequestBuilderGetQueryParameters($afterStart, $attendeeEmail, $attendeeName, $beforeEnd, $bookingUid, $eventTypeId, $status, $take);
    }

}
