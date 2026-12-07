<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FormPostSubmitConfig implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var FormPostSubmitConfig_behavior|null $behavior The behavior property
    */
    private ?FormPostSubmitConfig_behavior $behavior = null;
    
    /**
     * @var string|null $ctaLabel The ctaLabel property
    */
    private ?string $ctaLabel = null;
    
    /**
     * @var string|null $ctaUrl The ctaUrl property
    */
    private ?string $ctaUrl = null;
    
    /**
     * @var string|null $messageBody The messageBody property
    */
    private ?string $messageBody = null;
    
    /**
     * @var string|null $messageTitle The messageTitle property
    */
    private ?string $messageTitle = null;
    
    /**
     * @var bool|null $sendEmail The sendEmail property
    */
    private ?bool $sendEmail = null;
    
    /**
     * @var string|null $successUrl The successUrl property
    */
    private ?string $successUrl = null;
    
    /**
     * Instantiates a new FormPostSubmitConfig and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setBehavior(new FormPostSubmitConfig_behavior('show_message'));
        $this->setSendEmail(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FormPostSubmitConfig
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FormPostSubmitConfig {
        return new FormPostSubmitConfig();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the behavior property value. The behavior property
     * @return FormPostSubmitConfig_behavior|null
    */
    public function getBehavior(): ?FormPostSubmitConfig_behavior {
        return $this->behavior;
    }

    /**
     * Gets the ctaLabel property value. The ctaLabel property
     * @return string|null
    */
    public function getCtaLabel(): ?string {
        return $this->ctaLabel;
    }

    /**
     * Gets the ctaUrl property value. The ctaUrl property
     * @return string|null
    */
    public function getCtaUrl(): ?string {
        return $this->ctaUrl;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'behavior' => fn(ParseNode $n) => $o->setBehavior($n->getEnumValue(FormPostSubmitConfig_behavior::class)),
            'ctaLabel' => fn(ParseNode $n) => $o->setCtaLabel($n->getStringValue()),
            'ctaUrl' => fn(ParseNode $n) => $o->setCtaUrl($n->getStringValue()),
            'messageBody' => fn(ParseNode $n) => $o->setMessageBody($n->getStringValue()),
            'messageTitle' => fn(ParseNode $n) => $o->setMessageTitle($n->getStringValue()),
            'sendEmail' => fn(ParseNode $n) => $o->setSendEmail($n->getBooleanValue()),
            'successUrl' => fn(ParseNode $n) => $o->setSuccessUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the messageBody property value. The messageBody property
     * @return string|null
    */
    public function getMessageBody(): ?string {
        return $this->messageBody;
    }

    /**
     * Gets the messageTitle property value. The messageTitle property
     * @return string|null
    */
    public function getMessageTitle(): ?string {
        return $this->messageTitle;
    }

    /**
     * Gets the sendEmail property value. The sendEmail property
     * @return bool|null
    */
    public function getSendEmail(): ?bool {
        return $this->sendEmail;
    }

    /**
     * Gets the successUrl property value. The successUrl property
     * @return string|null
    */
    public function getSuccessUrl(): ?string {
        return $this->successUrl;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('behavior', $this->getBehavior());
        $writer->writeStringValue('ctaLabel', $this->getCtaLabel());
        $writer->writeStringValue('ctaUrl', $this->getCtaUrl());
        $writer->writeStringValue('messageBody', $this->getMessageBody());
        $writer->writeStringValue('messageTitle', $this->getMessageTitle());
        $writer->writeBooleanValue('sendEmail', $this->getSendEmail());
        $writer->writeStringValue('successUrl', $this->getSuccessUrl());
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
     * Sets the behavior property value. The behavior property
     * @param FormPostSubmitConfig_behavior|null $value Value to set for the behavior property.
    */
    public function setBehavior(?FormPostSubmitConfig_behavior $value): void {
        $this->behavior = $value;
    }

    /**
     * Sets the ctaLabel property value. The ctaLabel property
     * @param string|null $value Value to set for the ctaLabel property.
    */
    public function setCtaLabel(?string $value): void {
        $this->ctaLabel = $value;
    }

    /**
     * Sets the ctaUrl property value. The ctaUrl property
     * @param string|null $value Value to set for the ctaUrl property.
    */
    public function setCtaUrl(?string $value): void {
        $this->ctaUrl = $value;
    }

    /**
     * Sets the messageBody property value. The messageBody property
     * @param string|null $value Value to set for the messageBody property.
    */
    public function setMessageBody(?string $value): void {
        $this->messageBody = $value;
    }

    /**
     * Sets the messageTitle property value. The messageTitle property
     * @param string|null $value Value to set for the messageTitle property.
    */
    public function setMessageTitle(?string $value): void {
        $this->messageTitle = $value;
    }

    /**
     * Sets the sendEmail property value. The sendEmail property
     * @param bool|null $value Value to set for the sendEmail property.
    */
    public function setSendEmail(?bool $value): void {
        $this->sendEmail = $value;
    }

    /**
     * Sets the successUrl property value. The successUrl property
     * @param string|null $value Value to set for the successUrl property.
    */
    public function setSuccessUrl(?string $value): void {
        $this->successUrl = $value;
    }

}
