<?php

namespace MarketCanopy\Sdk\Client\V1;

use MarketCanopy\Sdk\Client\V1\Activities\ActivitiesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Applications\ApplicationsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Audit\AuditRequestBuilder;
use MarketCanopy\Sdk\Client\V1\AutomationRules\AutomationRulesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Blogs\BlogsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\CannedMessages\CannedMessagesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Cdrs\CdrsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\ContactImports\ContactImportsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Contacts\ContactsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\ContactSources\ContactSourcesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\ConversationsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\EmailTemplates\EmailTemplatesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\ErrorCodes\ErrorCodesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Fields\FieldsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\FieldSets\FieldSetsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Files\FilesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Firewall\FirewallRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Forms\FormsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Invoices\InvoicesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Knowledge\KnowledgeRequestBuilder;
use MarketCanopy\Sdk\Client\V1\KnowledgeCorpora\KnowledgeCorporaRequestBuilder;
use MarketCanopy\Sdk\Client\V1\KnowledgeDocuments\KnowledgeDocumentsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\LeadImports\LeadImportsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Leads\LeadsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Metering\MeteringRequestBuilder;
use MarketCanopy\Sdk\Client\V1\OneZerodlc\OneZerodlcRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Organizations\OrganizationsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\PhoneNumbers\PhoneNumbersRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Pipelines\PipelinesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Policies\PoliciesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Reports\ReportsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Scheduling\SchedulingRequestBuilder;
use MarketCanopy\Sdk\Client\V1\SlaPolicies\SlaPoliciesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Sms\SmsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Stages\StagesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Tags\TagsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Tasks\TasksRequestBuilder;
use MarketCanopy\Sdk\Client\V1\TeamChat\TeamChatRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Teams\TeamsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Users\UsersRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\VoipRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Webhooks\WebhooksRequestBuilder;
use MarketCanopy\Sdk\Client\V1\WorkflowRuns\WorkflowRunsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Workflows\WorkflowsRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1
*/
class V1RequestBuilder extends BaseRequestBuilder 
{
    /**
     * The activities property
    */
    public function activities(): ActivitiesRequestBuilder {
        return new ActivitiesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The applications property
    */
    public function applications(): ApplicationsRequestBuilder {
        return new ApplicationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The audit property
    */
    public function audit(): AuditRequestBuilder {
        return new AuditRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The automationRules property
    */
    public function automationRules(): AutomationRulesRequestBuilder {
        return new AutomationRulesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The blogs property
    */
    public function blogs(): BlogsRequestBuilder {
        return new BlogsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The cannedMessages property
    */
    public function cannedMessages(): CannedMessagesRequestBuilder {
        return new CannedMessagesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The cdrs property
    */
    public function cdrs(): CdrsRequestBuilder {
        return new CdrsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The contactImports property
    */
    public function contactImports(): ContactImportsRequestBuilder {
        return new ContactImportsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The contacts property
    */
    public function contacts(): ContactsRequestBuilder {
        return new ContactsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The contactSources property
    */
    public function contactSources(): ContactSourcesRequestBuilder {
        return new ContactSourcesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The conversations property
    */
    public function conversations(): ConversationsRequestBuilder {
        return new ConversationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The emailTemplates property
    */
    public function emailTemplates(): EmailTemplatesRequestBuilder {
        return new EmailTemplatesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The errorCodes property
    */
    public function errorCodes(): ErrorCodesRequestBuilder {
        return new ErrorCodesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The fields property
    */
    public function fields(): FieldsRequestBuilder {
        return new FieldsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The fieldSets property
    */
    public function fieldSets(): FieldSetsRequestBuilder {
        return new FieldSetsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The files property
    */
    public function files(): FilesRequestBuilder {
        return new FilesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The firewall property
    */
    public function firewall(): FirewallRequestBuilder {
        return new FirewallRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The forms property
    */
    public function forms(): FormsRequestBuilder {
        return new FormsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The invoices property
    */
    public function invoices(): InvoicesRequestBuilder {
        return new InvoicesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The knowledge property
    */
    public function knowledge(): KnowledgeRequestBuilder {
        return new KnowledgeRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The knowledgeCorpora property
    */
    public function knowledgeCorpora(): KnowledgeCorporaRequestBuilder {
        return new KnowledgeCorporaRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The knowledgeDocuments property
    */
    public function knowledgeDocuments(): KnowledgeDocumentsRequestBuilder {
        return new KnowledgeDocumentsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The leadImports property
    */
    public function leadImports(): LeadImportsRequestBuilder {
        return new LeadImportsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The leads property
    */
    public function leads(): LeadsRequestBuilder {
        return new LeadsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The metering property
    */
    public function metering(): MeteringRequestBuilder {
        return new MeteringRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The OneZerodlc property
    */
    public function oneZerodlc(): OneZerodlcRequestBuilder {
        return new OneZerodlcRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The organizations property
    */
    public function organizations(): OrganizationsRequestBuilder {
        return new OrganizationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The phoneNumbers property
    */
    public function phoneNumbers(): PhoneNumbersRequestBuilder {
        return new PhoneNumbersRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pipelines property
    */
    public function pipelines(): PipelinesRequestBuilder {
        return new PipelinesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The policies property
    */
    public function policies(): PoliciesRequestBuilder {
        return new PoliciesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The reports property
    */
    public function reports(): ReportsRequestBuilder {
        return new ReportsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The scheduling property
    */
    public function scheduling(): SchedulingRequestBuilder {
        return new SchedulingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The slaPolicies property
    */
    public function slaPolicies(): SlaPoliciesRequestBuilder {
        return new SlaPoliciesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sms property
    */
    public function sms(): SmsRequestBuilder {
        return new SmsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The stages property
    */
    public function stages(): StagesRequestBuilder {
        return new StagesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The tags property
    */
    public function tags(): TagsRequestBuilder {
        return new TagsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The tasks property
    */
    public function tasks(): TasksRequestBuilder {
        return new TasksRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The teamChat property
    */
    public function teamChat(): TeamChatRequestBuilder {
        return new TeamChatRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The teams property
    */
    public function teams(): TeamsRequestBuilder {
        return new TeamsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The users property
    */
    public function users(): UsersRequestBuilder {
        return new UsersRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The voip property
    */
    public function voip(): VoipRequestBuilder {
        return new VoipRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The webhooks property
    */
    public function webhooks(): WebhooksRequestBuilder {
        return new WebhooksRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The workflowRuns property
    */
    public function workflowRuns(): WorkflowRunsRequestBuilder {
        return new WorkflowRunsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The workflows property
    */
    public function workflows(): WorkflowsRequestBuilder {
        return new WorkflowsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new V1RequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
