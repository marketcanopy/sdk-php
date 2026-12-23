<?php

namespace MarketCanopy\Sdk\Client\V1\Activities;

use Microsoft\Kiota\Abstractions\Enum;

class GetRefTypeQueryParameterType extends Enum {
    public const LEAD = "Lead";
    public const APPLICATION = "Application";
    public const POLICY = "Policy";
    public const ORGANIZATION = "Organization";
    public const QUOTE = "Quote";
    public const INVOICE = "Invoice";
    public const SITE = "Site";
    public const TASK = "Task";
    public const USER = "User";
    public const ACTIVITY = "Activity";
    public const SUBMISSION = "Submission";
    public const CONVERSATION_MESSAGE = "ConversationMessage";
    public const CHANNEL_MESSAGE = "ChannelMessage";
    public const CUSTOM_RENEWAL = "CustomRenewal";
    public const CONTACT = "Contact";
    public const MKT_SCHEDULED_POST = "MktScheduledPost";
    public const ASSISTANT_PROFILE = "AssistantProfile";
    public const KNOWLEDGE_DOCUMENT = "KnowledgeDocument";
    public const ASSISTANT_SESSION = "AssistantSession";
    public const BROWSER_AGENT_RUN = "BrowserAgentRun";
    public const BLOG = "Blog";
    public const BLOG_POST = "BlogPost";
    public const KNOWLEDGE_ARTICLE_ASSET = "KnowledgeArticleAsset";
    public const TEN_DLC_BRAND = "TenDlcBrand";
    public const TEN_DLC_CAMPAIGN = "TenDlcCampaign";
    public const PHONE_NUMBER_PORT = "PhoneNumberPort";
    public const PHONE_NUMBER = "PhoneNumber";
    public const BILLING_RUN = "BillingRun";
    public const EDITOR_DOCUMENT = "EditorDocument";
    public const DESIGN = "Design";
    public const SERVICE_NOTICE = "ServiceNotice";
    public const EMAIL_CAMPAIGN = "EmailCampaign";
    public const EMAIL_SEQUENCE = "EmailSequence";
    public const STORE_PRODUCT = "StoreProduct";
}
