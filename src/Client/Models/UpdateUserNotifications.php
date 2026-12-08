<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateUserNotifications implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $competitorTeardownApp When false, competitor teardown notices are not added to this user’s notification bell.
    */
    private ?bool $competitorTeardownApp = null;
    
    /**
     * @var bool|null $competitorTeardownEmail Competitor teardown emails: when false, this user is not emailed when a competitor teardown is ready or when Canopy fixed pages.
    */
    private ?bool $competitorTeardownEmail = null;
    
    /**
     * @var bool|null $faxStatsDailyEmail When true, this user is emailed yesterday's fax stats each morning, Pacific time. Sent only while the user is a platform super admin.
    */
    private ?bool $faxStatsDailyEmail = null;
    
    /**
     * @var bool|null $meetingRecapEmail When false, this user is not emailed room meeting recaps when a meeting they took part in closes.
    */
    private ?bool $meetingRecapEmail = null;
    
    /**
     * @var bool|null $meetingRecapSms When true, this user is also texted a short room meeting recap. A no-op without a mobile number.
    */
    private ?bool $meetingRecapSms = null;
    
    /**
     * @var bool|null $missedCallEmail When false, this user is not emailed calls that rang them directly and ended unanswered.
    */
    private ?bool $missedCallEmail = null;
    
    /**
     * @var bool|null $missedCallSms When true, this user is also texted each missed direct call. A no-op without a mobile number.
    */
    private ?bool $missedCallSms = null;
    
    /**
     * @var bool|null $platformSalesDailyEmail When true, this user is emailed yesterday's Market Canopy platform sales each morning, Pacific time. Sent only while the user is a platform super admin.
    */
    private ?bool $platformSalesDailyEmail = null;
    
    /**
     * @var bool|null $taskDueAlerts When false, this user receives no task reminder, due or overdue alerts; the thresholds still fire once per task but write no row.
    */
    private ?bool $taskDueAlerts = null;
    
    /**
     * @var bool|null $unreadConversationEmail When false, this user is excluded from the unread-conversation digest email.
    */
    private ?bool $unreadConversationEmail = null;
    
    /**
     * @var bool|null $unreadConversationSms When false, this user does not receive the unread-conversation digest SMS alert.
    */
    private ?bool $unreadConversationSms = null;
    
    /**
     * @var bool|null $voicemailEmail When false, this user is not emailed voicemails left for them or for users who list them as an additional recipient.
    */
    private ?bool $voicemailEmail = null;
    
    /**
     * @var bool|null $voicemailSms When true, this user is also texted each voicemail and each AI-receptionist message left for them. A no-op without a mobile number.
    */
    private ?bool $voicemailSms = null;
    
    /**
     * Instantiates a new UpdateUserNotifications and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateUserNotifications
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateUserNotifications {
        return new UpdateUserNotifications();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the competitorTeardownApp property value. When false, competitor teardown notices are not added to this user’s notification bell.
     * @return bool|null
    */
    public function getCompetitorTeardownApp(): ?bool {
        return $this->competitorTeardownApp;
    }

    /**
     * Gets the competitorTeardownEmail property value. Competitor teardown emails: when false, this user is not emailed when a competitor teardown is ready or when Canopy fixed pages.
     * @return bool|null
    */
    public function getCompetitorTeardownEmail(): ?bool {
        return $this->competitorTeardownEmail;
    }

    /**
     * Gets the faxStatsDailyEmail property value. When true, this user is emailed yesterday's fax stats each morning, Pacific time. Sent only while the user is a platform super admin.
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
     * Gets the meetingRecapEmail property value. When false, this user is not emailed room meeting recaps when a meeting they took part in closes.
     * @return bool|null
    */
    public function getMeetingRecapEmail(): ?bool {
        return $this->meetingRecapEmail;
    }

    /**
     * Gets the meetingRecapSms property value. When true, this user is also texted a short room meeting recap. A no-op without a mobile number.
     * @return bool|null
    */
    public function getMeetingRecapSms(): ?bool {
        return $this->meetingRecapSms;
    }

    /**
     * Gets the missedCallEmail property value. When false, this user is not emailed calls that rang them directly and ended unanswered.
     * @return bool|null
    */
    public function getMissedCallEmail(): ?bool {
        return $this->missedCallEmail;
    }

    /**
     * Gets the missedCallSms property value. When true, this user is also texted each missed direct call. A no-op without a mobile number.
     * @return bool|null
    */
    public function getMissedCallSms(): ?bool {
        return $this->missedCallSms;
    }

    /**
     * Gets the platformSalesDailyEmail property value. When true, this user is emailed yesterday's Market Canopy platform sales each morning, Pacific time. Sent only while the user is a platform super admin.
     * @return bool|null
    */
    public function getPlatformSalesDailyEmail(): ?bool {
        return $this->platformSalesDailyEmail;
    }

    /**
     * Gets the taskDueAlerts property value. When false, this user receives no task reminder, due or overdue alerts; the thresholds still fire once per task but write no row.
     * @return bool|null
    */
    public function getTaskDueAlerts(): ?bool {
        return $this->taskDueAlerts;
    }

    /**
     * Gets the unreadConversationEmail property value. When false, this user is excluded from the unread-conversation digest email.
     * @return bool|null
    */
    public function getUnreadConversationEmail(): ?bool {
        return $this->unreadConversationEmail;
    }

    /**
     * Gets the unreadConversationSms property value. When false, this user does not receive the unread-conversation digest SMS alert.
     * @return bool|null
    */
    public function getUnreadConversationSms(): ?bool {
        return $this->unreadConversationSms;
    }

    /**
     * Gets the voicemailEmail property value. When false, this user is not emailed voicemails left for them or for users who list them as an additional recipient.
     * @return bool|null
    */
    public function getVoicemailEmail(): ?bool {
        return $this->voicemailEmail;
    }

    /**
     * Gets the voicemailSms property value. When true, this user is also texted each voicemail and each AI-receptionist message left for them. A no-op without a mobile number.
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
     * Sets the competitorTeardownApp property value. When false, competitor teardown notices are not added to this user’s notification bell.
     * @param bool|null $value Value to set for the competitorTeardownApp property.
    */
    public function setCompetitorTeardownApp(?bool $value): void {
        $this->competitorTeardownApp = $value;
    }

    /**
     * Sets the competitorTeardownEmail property value. Competitor teardown emails: when false, this user is not emailed when a competitor teardown is ready or when Canopy fixed pages.
     * @param bool|null $value Value to set for the competitorTeardownEmail property.
    */
    public function setCompetitorTeardownEmail(?bool $value): void {
        $this->competitorTeardownEmail = $value;
    }

    /**
     * Sets the faxStatsDailyEmail property value. When true, this user is emailed yesterday's fax stats each morning, Pacific time. Sent only while the user is a platform super admin.
     * @param bool|null $value Value to set for the faxStatsDailyEmail property.
    */
    public function setFaxStatsDailyEmail(?bool $value): void {
        $this->faxStatsDailyEmail = $value;
    }

    /**
     * Sets the meetingRecapEmail property value. When false, this user is not emailed room meeting recaps when a meeting they took part in closes.
     * @param bool|null $value Value to set for the meetingRecapEmail property.
    */
    public function setMeetingRecapEmail(?bool $value): void {
        $this->meetingRecapEmail = $value;
    }

    /**
     * Sets the meetingRecapSms property value. When true, this user is also texted a short room meeting recap. A no-op without a mobile number.
     * @param bool|null $value Value to set for the meetingRecapSms property.
    */
    public function setMeetingRecapSms(?bool $value): void {
        $this->meetingRecapSms = $value;
    }

    /**
     * Sets the missedCallEmail property value. When false, this user is not emailed calls that rang them directly and ended unanswered.
     * @param bool|null $value Value to set for the missedCallEmail property.
    */
    public function setMissedCallEmail(?bool $value): void {
        $this->missedCallEmail = $value;
    }

    /**
     * Sets the missedCallSms property value. When true, this user is also texted each missed direct call. A no-op without a mobile number.
     * @param bool|null $value Value to set for the missedCallSms property.
    */
    public function setMissedCallSms(?bool $value): void {
        $this->missedCallSms = $value;
    }

    /**
     * Sets the platformSalesDailyEmail property value. When true, this user is emailed yesterday's Market Canopy platform sales each morning, Pacific time. Sent only while the user is a platform super admin.
     * @param bool|null $value Value to set for the platformSalesDailyEmail property.
    */
    public function setPlatformSalesDailyEmail(?bool $value): void {
        $this->platformSalesDailyEmail = $value;
    }

    /**
     * Sets the taskDueAlerts property value. When false, this user receives no task reminder, due or overdue alerts; the thresholds still fire once per task but write no row.
     * @param bool|null $value Value to set for the taskDueAlerts property.
    */
    public function setTaskDueAlerts(?bool $value): void {
        $this->taskDueAlerts = $value;
    }

    /**
     * Sets the unreadConversationEmail property value. When false, this user is excluded from the unread-conversation digest email.
     * @param bool|null $value Value to set for the unreadConversationEmail property.
    */
    public function setUnreadConversationEmail(?bool $value): void {
        $this->unreadConversationEmail = $value;
    }

    /**
     * Sets the unreadConversationSms property value. When false, this user does not receive the unread-conversation digest SMS alert.
     * @param bool|null $value Value to set for the unreadConversationSms property.
    */
    public function setUnreadConversationSms(?bool $value): void {
        $this->unreadConversationSms = $value;
    }

    /**
     * Sets the voicemailEmail property value. When false, this user is not emailed voicemails left for them or for users who list them as an additional recipient.
     * @param bool|null $value Value to set for the voicemailEmail property.
    */
    public function setVoicemailEmail(?bool $value): void {
        $this->voicemailEmail = $value;
    }

    /**
     * Sets the voicemailSms property value. When true, this user is also texted each voicemail and each AI-receptionist message left for them. A no-op without a mobile number.
     * @param bool|null $value Value to set for the voicemailSms property.
    */
    public function setVoicemailSms(?bool $value): void {
        $this->voicemailSms = $value;
    }

}
