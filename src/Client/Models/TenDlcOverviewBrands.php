<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TenDlcOverviewBrands implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $needsAction The needsAction property
    */
    private ?float $needsAction = null;
    
    /**
     * @var float|null $registered The registered property
    */
    private ?float $registered = null;
    
    /**
     * @var float|null $total The total property
    */
    private ?float $total = null;
    
    /**
     * Instantiates a new TenDlcOverviewBrands and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TenDlcOverviewBrands
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TenDlcOverviewBrands {
        return new TenDlcOverviewBrands();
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
            'needsAction' => fn(ParseNode $n) => $o->setNeedsAction($n->getFloatValue()),
            'registered' => fn(ParseNode $n) => $o->setRegistered($n->getFloatValue()),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the needsAction property value. The needsAction property
     * @return float|null
    */
    public function getNeedsAction(): ?float {
        return $this->needsAction;
    }

    /**
     * Gets the registered property value. The registered property
     * @return float|null
    */
    public function getRegistered(): ?float {
        return $this->registered;
    }

    /**
     * Gets the total property value. The total property
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('needsAction', $this->getNeedsAction());
        $writer->writeFloatValue('registered', $this->getRegistered());
        $writer->writeFloatValue('total', $this->getTotal());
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
     * Sets the needsAction property value. The needsAction property
     * @param float|null $value Value to set for the needsAction property.
    */
    public function setNeedsAction(?float $value): void {
        $this->needsAction = $value;
    }

    /**
     * Sets the registered property value. The registered property
     * @param float|null $value Value to set for the registered property.
    */
    public function setRegistered(?float $value): void {
        $this->registered = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

}
