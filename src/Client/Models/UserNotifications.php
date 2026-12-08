<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserNotifications implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $competitorTeardownApp The same competitor teardown notices in the notification bell, with the same default.
    */
    private ?bool $competitorTeardownApp = null;
    
    /**
     * @var bool|null $competitorTeardownEmail Competitor teardown emails: an email when a competitor teardown is ready and when Canopy fixed pages. On `/users/me` this is the value in effect for the active organization: the person's choice, else on for members who can edit marketing sites and off for others. Absent elsewhere until the person chooses.
    */
    private ?bool $competitorTeardownEmail = null;
    
    /**
     * @var bool|null $faxStatsDailyEmail The daily fax stats email: yesterday's Fax Desk numbers each morning, Pacific time. Sent only while the person is a platform super admin. Defaults to false.
    */
    private ?bool $faxStatsDailyEmail = null;
    
    /**
     * @var bool|null $meetingRecapEmail When true, this user is emailed the outcome of each room meeting they took part in (summary, decisions, action items and approvals) when the meeting closes. Defaults to true.
    */
    private ?bool $meetingRecapEmail = null;
    
    /**
     * @var bool|null $meetingRecapSms When true, this user is also texted a short room meeting recap with a link to the meeting. Requires a mobile number. Defaults to false.
    */
    private ?bool $meetingRecapSms = null;
    
    /**
     * @var bool|null $missedCallEmail When true, this user is emailed each call that rang them directly and ended unanswered without a voicemail. Defaults to true.
    */
    private ?bool $missedCallEmail = null;
    
    /**
     * @var bool|null $missedCallSms When true, this user is also texted each missed direct call. Requires a mobile number. Defaults to false.
    */
    private ?bool $missedCallSms = null;
    
    /**
     * @var bool|null $platformSalesDailyEmail The daily platform sales email: yesterday's Market Canopy sign-ups, plans, revenue and AI usage each morning, Pacific time. Sent only while the person is a platform super admin. Defaults to false.
    */
    private ?bool $platformSalesDailyEmail = null;
    
    /**
     * @var bool|null $taskDueAlerts When true, this user receives task reminder, due and overdue alerts in the shared notification inbox. Defaults to true for new users.
    */
    private ?bool $taskDueAlerts = null;
    
    /**
     * @var bool|null $unreadConversationEmail When true, this user receives the unread-conversation digest email (sent after the org-configured delay when an assigned or fallback-recipient conversation still has unread inbound messages). Defaults to true for new users.
    */
    private ?bool $unreadConversationEmail = null;
    
    /**
     * @var bool|null $unreadConversationSms When true, the unread-conversation digest also sends an SMS alert — but only when the user has a mobile number. Defaults to true for new users (a no-op until a mobile is set).
    */
    private ?bool $unreadConversationSms = null;
    
    /**
     * @var bool|null $voicemailEmail When true, this user is emailed each voicemail left for them, and each voicemail left for a user who lists them as an additional recipient. Defaults to true.
    */
    private ?bool $voicemailEmail = null;
    
    /**
     * @var bool|null $voicemailSms When true, this user is also texted each voicemail and each AI-receptionist message left for them. Requires a mobile number. Defaults to false.
    */
    private ?bool $voicemailSms = null;
    
    /**
     * Instantiates a new UserNotifications and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserNotifications
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserNotifications {
        return new UserNotifications();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the competitorTeardownApp property value. The same competitor teardown notices in the notification bell, with the same default.
     * @return bool|null
    */
    public function getCompetitorTeardownApp(): ?bool {
        return $this->competitorTeardownApp;
    }

    /**
     * Gets the competitorTeardownEmail property value. Competitor teardown emails: an email when a competitor teardown is ready and when Canopy fixed pages. On `/users/me` this is the value in effect for the active organization: the person's choice, else on for members who can edit marketing sites and off for others. Absent elsewhere until the person chooses.
     * @return bool|null
    */
    public function getCompetitorTeardownEmail(): ?bool {
        return $this->competitorTeardownEmail;
    }

    /**
     * Gets the faxStatsDailyEmail property value. The daily fax stats email: yesterday's Fax Desk numbers each morning, Pacific time. Sent only while the person is a platform super admin. Defaults to false.
     * @return bool|null
    */
    public function getFaxStatsDailyEmail(): ?bool {
        return $this->faxStatsDailyEmail;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'competitorTeardownApp' => fn(ParseNode $n) => $o->setCompetitorTeardownApp($n->getBooleanValue()),
            'competitorTeardownEmail' => fn(ParseNode $n) => $o->setCompetitorTeardownEmail($n->getBooleanValue()),
            'faxStatsDailyEmail' => fn(ParseNode $n) => $o->setFaxStatsDailyEmail($n->getBooleanValue()),
            'meetingRecapEmail' => fn(ParseNode $n) => $o->setMeetingRecapEmail($n->getBooleanValue()),
            'meetingRecapSms' => fn(ParseNode $n) => $o->setMeetingRecapSms($n->getBooleanValue()),
            'missedCallEmail' => fn(ParseNode $n) => $o->setMissedCallEmail($n->getBooleanValue()),
            'missedCallSms' => fn(ParseNode $n) => $o->setMissedCallSms($n->getBooleanValue()),
            'platformSalesDailyEmail' => fn(ParseNode $n) => $o->setPlatformSalesDailyEmail($n->getBooleanValue()),
            'taskDueAlerts' => fn(ParseNode $n) => $o->setTaskDueAlerts($n->getBooleanValue()),
            'unreadConversationEmail' => fn(ParseNode $n) => $o->setUnreadConversationEmail($n->getBooleanValue()),
            'unreadConversationSms' => fn(ParseNode $n) => $o->setUnreadConversationSms($n->getBooleanValue()),
            'voicemailEmail' => fn(ParseNode $n) => $o->setVoicemailEmail($n->getBooleanValue()),
            'voicemailSms' => fn(ParseNode $n) => $o->setVoicemailSms($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the meetingRecapEmail property value. When true, this user is emailed the outcome of each room meeting they took part in (summary, decisions, action items and approvals) when the meeting closes. Defaults to true.
     * @return bool|null
    */
    public function getMeetingRecapEmail(): ?bool {
        return $this->meetingRecapEmail;
    }

    /**
     * Gets the meetingRecapSms property value. When true, this user is also texted a short room meeting recap with a link to the meeting. Requires a mobile number. Defaults to false.
     * @return bool|null
    */
    public function getMeetingRecapSms(): ?bool {
        return $this->meetingRecapSms;
    }

    /**
     * Gets the missedCallEmail property value. When true, this user is emailed each call that rang them directly and ended unanswered without a voicemail. Defaults to true.
     * @return bool|null
    */
    public function getMissedCallEmail(): ?bool {
        return $this->missedCallEmail;
    }

    /**
     * Gets the missedCallSms property value. When true, this user is also texted each missed direct call. Requires a mobile number. Defaults to false.
     * @return bool|null
    */
    public function getMissedCallSms(): ?bool {
        return $this->missedCallSms;
    }

    /**
     * Gets the platformSalesDailyEmail property value. The daily platform sales email: yesterday's Market Canopy sign-ups, plans, revenue and AI usage each morning, Pacific time. Sent only while the person is a platform super admin. Defaults to false.
     * @return bool|null
    */
    public function getPlatformSalesDailyEmail(): ?bool {
        return $this->platformSalesDailyEmail;
    }

    /**
     * Gets the taskDueAlerts property value. When true, this user receives task reminder, due and overdue alerts in the shared notification inbox. Defaults to true for new users.
     * @return bool|null
    */
    public function getTaskDueAlerts(): ?bool {
        return $this->taskDueAlerts;
    }

    /**
     * Gets the unreadConversationEmail property value. When true, this user receives the unread-conversation digest email (sent after the org-configured delay when an assigned or fallback-recipient conversation still has unread inbound messages). Defaults to true for new users.
     * @return bool|null
    */
    public function getUnreadConversationEmail(): ?bool {
        return $this->unreadConversationEmail;
    }

    /**
     * Gets the unreadConversationSms property value. When true, the unread-conversation digest also sends an SMS alert — but only when the user has a mobile number. Defaults to true for new users (a no-op until a mobile is set).
     * @return bool|null
    */
    public function getUnreadConversationSms(): ?bool {
        return $this->unreadConversationSms;
    }

    /**
     * Gets the voicemailEmail property value. When true, this user is emailed each voicemail left for them, and each voicemail left for a user who lists them as an additional recipient. Defaults to true.
     * @return bool|null
    */
    public function getVoicemailEmail(): ?bool {
        return $this->voicemailEmail;
    }

    /**
     * Gets the voicemailSms property value. When true, this user is also texted each voicemail and each AI-receptionist message left for them. Requires a mobile number. Defaults to false.
     * @return bool|null
    */
    public function getVoicemailSms(): ?bool {
        return $this->voicemailSms;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('competitorTeardownApp', $this->getCompetitorTeardownApp());
        $writer->writeBooleanValue('competitorTeardownEmail', $this->getCompetitorTeardownEmail());
        $writer->writeBooleanValue('faxStatsDailyEmail', $this->getFaxStatsDailyEmail());
        $writer->writeBooleanValue('meetingRecapEmail', $this->getMeetingRecapEmail());
        $writer->writeBooleanValue('meetingRecapSms', $this->getMeetingRecapSms());
        $writer->writeBooleanValue('missedCallEmail', $this->getMissedCallEmail());
        $writer->writeBooleanValue('missedCallSms', $this->getMissedCallSms());
        $writer->writeBooleanValue('platformSalesDailyEmail', $this->getPlatformSalesDailyEmail());
        $writer->writeBooleanValue('taskDueAlerts', $this->getTaskDueAlerts());
        $writer->writeBooleanValue('unreadConversationEmail', $this->getUnreadConversationEmail());
        $writer->writeBooleanValue('unreadConversationSms', $this->getUnreadConversationSms());
        $writer->writeBooleanValue('voicemailEmail', $this->getVoicemailEmail());
        $writer->writeBooleanValue('voicemailSms', $this->getVoicemailSms());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the competitorTeardownApp property value. The same competitor teardown notices in the notification bell, with the same default.
     * @param bool|null $value Value to set for the competitorTeardownApp property.
    */
    public function setCompetitorTeardownApp(?bool $value): void {
        $this->competitorTeardownApp = $value;
    }

    /**
     * Sets the competitorTeardownEmail property value. Competitor teardown emails: an email when a competitor teardown is ready and when Canopy fixed pages. On `/users/me` this is the value in effect for the active organization: the person's choice, else on for members who can edit marketing sites and off for others. Absent elsewhere until the person chooses.
     * @param bool|null $value Value to set for the competitorTeardownEmail property.
    */
    public function setCompetitorTeardownEmail(?bool $value): void {
        $this->competitorTeardownEmail = $value;
    }

    /**
     * Sets the faxStatsDailyEmail property value. The daily fax stats email: yesterday's Fax Desk numbers each morning, Pacific time. Sent only while the person is a platform super admin. Defaults to false.
     * @param bool|null $value Value to set for the faxStatsDailyEmail property.
    */
    public function setFaxStatsDailyEmail(?bool $value): void {
        $this->faxStatsDailyEmail = $value;
    }

    /**
     * Sets the meetingRecapEmail property value. When true, this user is emailed the outcome of each room meeting they took part in (summary, decisions, action items and approvals) when the meeting closes. Defaults to true.
     * @param bool|null $value Value to set for the meetingRecapEmail property.
    */
    public function setMeetingRecapEmail(?bool $value): void {
        $this->meetingRecapEmail = $value;
    }

    /**
     * Sets the meetingRecapSms property value. When true, this user is also texted a short room meeting recap with a link to the meeting. Requires a mobile number. Defaults to false.
     * @param bool|null $value Value to set for the meetingRecapSms property.
    */
    public function setMeetingRecapSms(?bool $value): void {
        $this->meetingRecapSms = $value;
    }

    /**
     * Sets the missedCallEmail property value. When true, this user is emailed each call that rang them directly and ended unanswered without a voicemail. Defaults to true.
     * @param bool|null $value Value to set for the missedCallEmail property.
    */
    public function setMissedCallEmail(?bool $value): void {
        $this->missedCallEmail = $value;
    }

    /**
     * Sets the missedCallSms property value. When true, this user is also texted each missed direct call. Requires a mobile number. Defaults to false.
     * @param bool|null $value Value to set for the missedCallSms property.
    */
    public function setMissedCallSms(?bool $value): void {
        $this->missedCallSms = $value;
    }

    /**
     * Sets the platformSalesDailyEmail property value. The daily platform sales email: yesterday's Market Canopy sign-ups, plans, revenue and AI usage each morning, Pacific time. Sent only while the person is a platform super admin. Defaults to false.
     * @param bool|null $value Value to set for the platformSalesDailyEmail property.
    */
    public function setPlatformSalesDailyEmail(?bool $value): void {
        $this->platformSalesDailyEmail = $value;
    }

    /**
     * Sets the taskDueAlerts property value. When true, this user receives task reminder, due and overdue alerts in the shared notification inbox. Defaults to true for new users.
     * @param bool|null $value Value to set for the taskDueAlerts property.
    */
    public function setTaskDueAlerts(?bool $value): void {
        $this->taskDueAlerts = $value;
    }

    /**
     * Sets the unreadConversationEmail property value. When true, this user receives the unread-conversation digest email (sent after the org-configured delay when an assigned or fallback-recipient conversation still has unread inbound messages). Defaults to true for new users.
     * @param bool|null $value Value to set for the unreadConversationEmail property.
    */
    public function setUnreadConversationEmail(?bool $value): void {
        $this->unreadConversationEmail = $value;
    }

    /**
     * Sets the unreadConversationSms property value. When true, the unread-conversation digest also sends an SMS alert — but only when the user has a mobile number. Defaults to true for new users (a no-op until a mobile is set).
     * @param bool|null $value Value to set for the unreadConversationSms property.
    */
    public function setUnreadConversationSms(?bool $value): void {
        $this->unreadConversationSms = $value;
    }

    /**
     * Sets the voicemailEmail property value. When true, this user is emailed each voicemail left for them, and each voicemail left for a user who lists them as an additional recipient. Defaults to true.
     * @param bool|null $value Value to set for the voicemailEmail property.
    */
    public function setVoicemailEmail(?bool $value): void {
        $this->voicemailEmail = $value;
    }

    /**
     * Sets the voicemailSms property value. When true, this user is also texted each voicemail and each AI-receptionist message left for them. Requires a mobile number. Defaults to false.
     * @param bool|null $value Value to set for the voicemailSms property.
    */
    public function setVoicemailSms(?bool $value): void {
        $this->voicemailSms = $value;
    }

}
