<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PaymentPlanSummary implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PaymentPlanFinancingSummary|null $financing Financing subdoc summary. Present only when the underlying PaymentPlan is materially populated as a financed plan.
    */
    private ?PaymentPlanFinancingSummary $financing = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var PaymentPlanStatus|null $status The status property
    */
    private ?PaymentPlanStatus $status = null;
    
    /**
     * @var PaymentPlanType|null $type The type property
    */
    private ?PaymentPlanType $type = null;
    
    /**
     * Instantiates a new PaymentPlanSummary and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PaymentPlanSummary
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PaymentPlanSummary {
        return new PaymentPlanSummary();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'financing' => fn(ParseNode $n) => $o->setFinancing($n->getObjectValue([PaymentPlanFinancingSummary::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PaymentPlanStatus::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(PaymentPlanType::class)),
        ];
    }

    /**
     * Gets the financing property value. Financing subdoc summary. Present only when the underlying PaymentPlan is materially populated as a financed plan.
     * @return PaymentPlanFinancingSummary|null
    */
    public function getFinancing(): ?PaymentPlanFinancingSummary {
        return $this->financing;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the status property value. The status property
     * @return PaymentPlanStatus|null
    */
    public function getStatus(): ?PaymentPlanStatus {
        return $this->status;
    }

    /**
     * Gets the type property value. The type property
     * @return PaymentPlanType|null
    */
    public function getType(): ?PaymentPlanType {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('financing', $this->getFinancing());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the financing property value. Financing subdoc summary. Present only when the underlying PaymentPlan is materially populated as a financed plan.
     * @param PaymentPlanFinancingSummary|null $value Value to set for the financing property.
    */
    public function setFinancing(?PaymentPlanFinancingSummary $value): void {
        $this->financing = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PaymentPlanStatus|null $value Value to set for the status property.
    */
    public function setStatus(?PaymentPlanStatus $value): void {
        $this->status = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param PaymentPlanType|null $value Value to set for the type property.
    */
    public function setType(?PaymentPlanType $value): void {
        $this->type = $value;
    }

}
