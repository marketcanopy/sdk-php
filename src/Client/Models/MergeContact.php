<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MergeContact implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<MergeContact_keepFromMergee>|null $keepFromMergee Fields whose value comes from the mergee instead of the base (ADR 0694 decision 2's side-by-side merge). Other fields keep the base's value and fill its blanks from the mergee.
    */
    private ?array $keepFromMergee = null;
    
    /**
     * @var string|null $mergeeId Contact to merge into the base (tombstoned afterwards)
    */
    private ?string $mergeeId = null;
    
    /**
     * @var MergeContactOverwrite|null $overwrite The overwrite property
    */
    private ?MergeContactOverwrite $overwrite = null;
    
    /**
     * Instantiates a new MergeContact and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MergeContact
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MergeContact {
        return new MergeContact();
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
            'keepFromMergee' => fn(ParseNode $n) => $o->setKeepFromMergee($n->getCollectionOfEnumValues(MergeContact_keepFromMergee::class)),
            'mergeeId' => fn(ParseNode $n) => $o->setMergeeId($n->getStringValue()),
            'overwrite' => fn(ParseNode $n) => $o->setOverwrite($n->getObjectValue([MergeContactOverwrite::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the keepFromMergee property value. Fields whose value comes from the mergee instead of the base (ADR 0694 decision 2's side-by-side merge). Other fields keep the base's value and fill its blanks from the mergee.
     * @return array<MergeContact_keepFromMergee>|null
    */
    public function getKeepFromMergee(): ?array {
        return $this->keepFromMergee;
    }

    /**
     * Gets the mergeeId property value. Contact to merge into the base (tombstoned afterwards)
     * @return string|null
    */
    public function getMergeeId(): ?string {
        return $this->mergeeId;
    }

    /**
     * Gets the overwrite property value. The overwrite property
     * @return MergeContactOverwrite|null
    */
    public function getOverwrite(): ?MergeContactOverwrite {
        return $this->overwrite;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('keepFromMergee', $this->getKeepFromMergee());
        $writer->writeStringValue('mergeeId', $this->getMergeeId());
        $writer->writeObjectValue('overwrite', $this->getOverwrite());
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
     * Sets the keepFromMergee property value. Fields whose value comes from the mergee instead of the base (ADR 0694 decision 2's side-by-side merge). Other fields keep the base's value and fill its blanks from the mergee.
     * @param array<MergeContact_keepFromMergee>|null $value Value to set for the keepFromMergee property.
    */
    public function setKeepFromMergee(?array $value): void {
        $this->keepFromMergee = $value;
    }

    /**
     * Sets the mergeeId property value. Contact to merge into the base (tombstoned afterwards)
     * @param string|null $value Value to set for the mergeeId property.
    */
    public function setMergeeId(?string $value): void {
        $this->mergeeId = $value;
    }

    /**
     * Sets the overwrite property value. The overwrite property
     * @param MergeContactOverwrite|null $value Value to set for the overwrite property.
    */
    public function setOverwrite(?MergeContactOverwrite $value): void {
        $this->overwrite = $value;
    }

}
