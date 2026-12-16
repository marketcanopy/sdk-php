<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class WorkflowNode_type extends Enum {
    public const TRIGGER_MANUAL = "trigger_manual";
    public const TRIGGER_EVENT = "trigger_event";
    public const TRIGGER_SCHEDULE = "trigger_schedule";
    public const CONDITION = "condition";
    public const CONDITION_SWITCH = "condition_switch";
    public const ACTION_SEND_EMAIL = "action_send_email";
    public const ACTION_SEND_SMS = "action_send_sms";
    public const ACTION_SEND_MARKETING_EMAIL = "action_send_marketing_email";
    public const ACTION_QUEUE_EMAIL_DRAFT = "action_queue_email_draft";
    public const ACTION_QUEUE_SMS_DRAFT = "action_queue_sms_draft";
    public const ACTION_SEND_QUOTE_EMAIL = "action_send_quote_email";
    public const ACTION_APPLY_TAG = "action_apply_tag";
    public const ACTION_REMOVE_TAG = "action_remove_tag";
    public const ACTION_UPDATE_STAGE = "action_update_stage";
    public const ACTION_UPDATE_STATUS = "action_update_status";
    public const ACTION_WAIT = "action_wait";
    public const ACTION_END = "action_end";
    public const ACTION_LOOKUP = "action_lookup";
    public const ACTION_GET_CARRIER_QUOTE = "action_get_carrier_quote";
    public const ACTION_BIND_POLICY = "action_bind_policy";
    public const ACTION_RUN_BROWSER_AGENT = "action_run_browser_agent";
    public const ACTION_CREATE_TASK = "action_create_task";
    public const ACTION_UPDATE_TASK = "action_update_task";
}
