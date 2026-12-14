<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MergeContactDuplicate implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<MergeContactDuplicate_keepFromMergee>|null $keepFromMergee Fields whose value comes from the other contact; every other field keeps the survivor's value and fills its blanks.
    */
    private ?array $keepFromMergee = null;
    
    /**
     * @var string|null $survivorId The contact that survives: one of the pair. The other is merged into it.
    */
    private ?string $survivorId = null;
    
    /**
     * Instantiates a new MergeContactDuplicate and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MergeContactDuplicate
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MergeContactDuplicate {
        return new MergeContactDuplicate();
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
            'keepFromMergee' => fn(ParseNode $n) => $o->setKeepFromMergee($n->getCollectionOfEnumValues(MergeContactDuplicate_keepFromMergee::class)),
            'survivorId' => fn(ParseNode $n) => $o->setSurvivorId($n->getStringValue()),
        ];
    }

    /**
     * Gets the keepFromMergee property value. Fields whose value comes from the other contact; every other field keeps the survivor's value and fills its blanks.
     * @return array<MergeContactDuplicate_keepFromMergee>|null
    */
    public function getKeepFromMergee(): ?array {
        return $this->keepFromMergee;
    }

    /**
     * Gets the survivorId property value. The contact that survives: one of the pair. The other is merged into it.
     * @return string|null
    */
    public function getSurvivorId(): ?string {
        return $this->survivorId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('keepFromMergee', $this->getKeepFromMergee());
        $writer->writeStringValue('survivorId', $this->getSurvivorId());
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
     * Sets the keepFromMergee property value. Fields whose value comes from the other contact; every other field keeps the survivor's value and fills its blanks.
     * @param array<MergeContactDuplicate_keepFromMergee>|null $value Value to set for the keepFromMergee property.
    */
    public function setKeepFromMergee(?array $value): void {
        $this->keepFromMergee = $value;
    }

    /**
     * Sets the survivorId property value. The contact that survives: one of the pair. The other is merged into it.
     * @param string|null $value Value to set for the survivorId property.
    */
    public function setSurvivorId(?string $value): void {
        $this->survivorId = $value;
    }

}
