<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class SlaEscalationInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $afterBreachMins The afterBreachMins property
    */
    private ?float $afterBreachMins = null;
    
    /**
     * @var array<string>|null $notifyUserIds The notifyUserIds property
    */
    private ?array $notifyUserIds = null;
    
    /**
     * Instantiates a new SlaEscalationInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SlaEscalationInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SlaEscalationInput {
        return new SlaEscalationInput();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the afterBreachMins property value. The afterBreachMins property
     * @return float|null
    */
    public function getAfterBreachMins(): ?float {
        return $this->afterBreachMins;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'afterBreachMins' => fn(ParseNode $n) => $o->setAfterBreachMins($n->getFloatValue()),
            'notifyUserIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setNotifyUserIds($val);
            },
        ];
    }

    /**
     * Gets the notifyUserIds property value. The notifyUserIds property
     * @return array<string>|null
    */
    public function getNotifyUserIds(): ?array {
        return $this->notifyUserIds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('afterBreachMins', $this->getAfterBreachMins());
        $writer->writeCollectionOfPrimitiveValues('notifyUserIds', $this->getNotifyUserIds());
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
     * Sets the afterBreachMins property value. The afterBreachMins property
     * @param float|null $value Value to set for the afterBreachMins property.
    */
    public function setAfterBreachMins(?float $value): void {
        $this->afterBreachMins = $value;
    }

    /**
     * Sets the notifyUserIds property value. The notifyUserIds property
     * @param array<string>|null $value Value to set for the notifyUserIds property.
    */
    public function setNotifyUserIds(?array $value): void {
        $this->notifyUserIds = $value;
    }

}
