<?php

namespace MarketCanopy\Sdk\Client\V1\Leads\Item\Emails;

/**
 * Lists email messages associated with this lead. Scoped to email only; other channels appear under the lead's conversations.Requires the API key permission `email_logs.get`.
*/
class EmailsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $applicationId Application ID whose subtree narrows Application/Quote/Policy email arms. Lead-arm emails are always included.
    */
    public ?string $applicationId = null;
    
    /**
     * @var string|null $contactId Filter by contact id (emails stamped with this contact)
    */
    public ?string $contactId = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var string|null $messageId Filter by provider messageId
    */
    public ?string $messageId = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var string|null $recipientEmail Filter by recipient email
    */
    public ?string $recipientEmail = null;
    
    /**
     * @var string|null $search Search query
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
     * @var GetStatusQueryParameterType|null $status 
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * @var string|null $templateId Filter by template id
    */
    public ?string $templateId = null;
    
    /**
     * Instantiates a new EmailsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $applicationId Application ID whose subtree narrows Application/Quote/Policy email arms. Lead-arm emails are always included.
     * @param string|null $contactId Filter by contact id (emails stamped with this contact)
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param string|null $messageId Filter by provider messageId
     * @param float|null $page Page number (1-indexed)
     * @param string|null $recipientEmail Filter by recipient email
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
     * @param string|null $templateId Filter by template id
    */
    public function __construct(?string $applicationId = null, ?string $contactId = null, ?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?string $messageId = null, ?float $page = null, ?string $recipientEmail = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null, ?string $templateId = null) {
        $this->applicationId = $applicationId;
        $this->contactId = $contactId;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->limit = $limit;
        $this->messageId = $messageId;
        $this->page = $page;
        $this->recipientEmail = $recipientEmail;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
        $this->templateId = $templateId;
    }

}
