<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CarrierAppointmentBrowserAccess implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $connectionUpdatedAt When the connection was last replaced
    */
    private ?DateTime $connectionUpdatedAt = null;
    
    /**
     * @var ObjectId|null $credentialId Saved organization credential id
    */
    private ?ObjectId $credentialId = null;
    
    /**
     * @var array<CarrierAppointmentBrowserCredentialField>|null $fields The fields property
    */
    private ?array $fields = null;
    
    /**
     * @var CarrierAppointmentBrowserAccess_inputs|null $inputs Values for the playbook's named appointment inputs (producer code, agency id). Not secrets.
    */
    private ?CarrierAppointmentBrowserAccess_inputs $inputs = null;
    
    /**
     * @var string|null $instructions Agency instructions for the browser agent; never secrets
    */
    private ?string $instructions = null;
    
    /**
     * @var string|null $lastLoginError The last sign-in failure, safe to display
    */
    private ?string $lastLoginError = null;
    
    /**
     * @var DateTime|null $lastVerifiedAt When a browser run last signed in
    */
    private ?DateTime $lastVerifiedAt = null;
    
    /**
     * @var CarrierAppointmentBrowserAccess_loginStatus|null $loginStatus `verified` once a browser run signed in with this connection; reset when the connection changes
    */
    private ?CarrierAppointmentBrowserAccess_loginStatus $loginStatus = null;
    
    /**
     * @var CarrierAppointmentBrowserAccess_source|null $source The source property
    */
    private ?CarrierAppointmentBrowserAccess_source $source = null;
    
    /**
     * Instantiates a new CarrierAppointmentBrowserAccess and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setLoginStatus(new CarrierAppointmentBrowserAccess_loginStatus('unverified'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CarrierAppointmentBrowserAccess
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CarrierAppointmentBrowserAccess {
        return new CarrierAppointmentBrowserAccess();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the connectionUpdatedAt property value. When the connection was last replaced
     * @return DateTime|null
    */
    public function getConnectionUpdatedAt(): ?DateTime {
        return $this->connectionUpdatedAt;
    }

    /**
     * Gets the credentialId property value. Saved organization credential id
     * @return ObjectId|null
    */
    public function getCredentialId(): ?ObjectId {
        return $this->credentialId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'connectionUpdatedAt' => fn(ParseNode $n) => $o->setConnectionUpdatedAt($n->getDateTimeValue()),
            'credentialId' => fn(ParseNode $n) => $o->setCredentialId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'fields' => fn(ParseNode $n) => $o->setFields($n->getCollectionOfObjectValues([CarrierAppointmentBrowserCredentialField::class, 'createFromDiscriminatorValue'])),
            'inputs' => fn(ParseNode $n) => $o->setInputs($n->getObjectValue([CarrierAppointmentBrowserAccess_inputs::class, 'createFromDiscriminatorValue'])),
            'instructions' => fn(ParseNode $n) => $o->setInstructions($n->getStringValue()),
            'lastLoginError' => fn(ParseNode $n) => $o->setLastLoginError($n->getStringValue()),
            'lastVerifiedAt' => fn(ParseNode $n) => $o->setLastVerifiedAt($n->getDateTimeValue()),
            'loginStatus' => fn(ParseNode $n) => $o->setLoginStatus($n->getEnumValue(CarrierAppointmentBrowserAccess_loginStatus::class)),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(CarrierAppointmentBrowserAccess_source::class)),
        ];
    }

    /**
     * Gets the fields property value. The fields property
     * @return array<CarrierAppointmentBrowserCredentialField>|null
    */
    public function getFields(): ?array {
        return $this->fields;
    }

    /**
     * Gets the inputs property value. Values for the playbook's named appointment inputs (producer code, agency id). Not secrets.
     * @return CarrierAppointmentBrowserAccess_inputs|null
    */
    public function getInputs(): ?CarrierAppointmentBrowserAccess_inputs {
        return $this->inputs;
    }

    /**
     * Gets the instructions property value. Agency instructions for the browser agent; never secrets
     * @return string|null
    */
    public function getInstructions(): ?string {
        return $this->instructions;
    }

    /**
     * Gets the lastLoginError property value. The last sign-in failure, safe to display
     * @return string|null
    */
    public function getLastLoginError(): ?string {
        return $this->lastLoginError;
    }

    /**
     * Gets the lastVerifiedAt property value. When a browser run last signed in
     * @return DateTime|null
    */
    public function getLastVerifiedAt(): ?DateTime {
        return $this->lastVerifiedAt;
    }

    /**
     * Gets the loginStatus property value. `verified` once a browser run signed in with this connection; reset when the connection changes
     * @return CarrierAppointmentBrowserAccess_loginStatus|null
    */
    public function getLoginStatus(): ?CarrierAppointmentBrowserAccess_loginStatus {
        return $this->loginStatus;
    }

    /**
     * Gets the source property value. The source property
     * @return CarrierAppointmentBrowserAccess_source|null
    */
    public function getSource(): ?CarrierAppointmentBrowserAccess_source {
        return $this->source;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('connectionUpdatedAt', $this->getConnectionUpdatedAt());
        $writer->writeObjectValue('credentialId', $this->getCredentialId());
        $writer->writeCollectionOfObjectValues('fields', $this->getFields());
        $writer->writeObjectValue('inputs', $this->getInputs());
        $writer->writeStringValue('instructions', $this->getInstructions());
        $writer->writeStringValue('lastLoginError', $this->getLastLoginError());
        $writer->writeDateTimeValue('lastVerifiedAt', $this->getLastVerifiedAt());
        $writer->writeEnumValue('loginStatus', $this->getLoginStatus());
        $writer->writeEnumValue('source', $this->getSource());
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
     * Sets the connectionUpdatedAt property value. When the connection was last replaced
     * @param DateTime|null $value Value to set for the connectionUpdatedAt property.
    */
    public function setConnectionUpdatedAt(?DateTime $value): void {
        $this->connectionUpdatedAt = $value;
    }

    /**
     * Sets the credentialId property value. Saved organization credential id
     * @param ObjectId|null $value Value to set for the credentialId property.
    */
    public function setCredentialId(?ObjectId $value): void {
        $this->credentialId = $value;
    }

    /**
     * Sets the fields property value. The fields property
     * @param array<CarrierAppointmentBrowserCredentialField>|null $value Value to set for the fields property.
    */
    public function setFields(?array $value): void {
        $this->fields = $value;
    }

    /**
     * Sets the inputs property value. Values for the playbook's named appointment inputs (producer code, agency id). Not secrets.
     * @param CarrierAppointmentBrowserAccess_inputs|null $value Value to set for the inputs property.
    */
    public function setInputs(?CarrierAppointmentBrowserAccess_inputs $value): void {
        $this->inputs = $value;
    }

    /**
     * Sets the instructions property value. Agency instructions for the browser agent; never secrets
     * @param string|null $value Value to set for the instructions property.
    */
    public function setInstructions(?string $value): void {
        $this->instructions = $value;
    }

    /**
     * Sets the lastLoginError property value. The last sign-in failure, safe to display
     * @param string|null $value Value to set for the lastLoginError property.
    */
    public function setLastLoginError(?string $value): void {
        $this->lastLoginError = $value;
    }

    /**
     * Sets the lastVerifiedAt property value. When a browser run last signed in
     * @param DateTime|null $value Value to set for the lastVerifiedAt property.
    */
    public function setLastVerifiedAt(?DateTime $value): void {
        $this->lastVerifiedAt = $value;
    }

    /**
     * Sets the loginStatus property value. `verified` once a browser run signed in with this connection; reset when the connection changes
     * @param CarrierAppointmentBrowserAccess_loginStatus|null $value Value to set for the loginStatus property.
    */
    public function setLoginStatus(?CarrierAppointmentBrowserAccess_loginStatus $value): void {
        $this->loginStatus = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param CarrierAppointmentBrowserAccess_source|null $value Value to set for the source property.
    */
    public function setSource(?CarrierAppointmentBrowserAccess_source $value): void {
        $this->source = $value;
    }

}
