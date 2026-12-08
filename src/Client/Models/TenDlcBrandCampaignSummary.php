<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TenDlcBrandCampaignSummary implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var TenDlcBrandCampaignSummary_status|null $status The status property
    */
    private ?TenDlcBrandCampaignSummary_status $status = null;
    
    /**
     * @var TenDlcBrandCampaignSummary_useCase|null $useCase The useCase property
    */
    private ?TenDlcBrandCampaignSummary_useCase $useCase = null;
    
    /**
     * Instantiates a new TenDlcBrandCampaignSummary and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TenDlcBrandCampaignSummary
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TenDlcBrandCampaignSummary {
        return new TenDlcBrandCampaignSummary();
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
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(TenDlcBrandCampaignSummary_status::class)),
            'useCase' => fn(ParseNode $n) => $o->setUseCase($n->getEnumValue(TenDlcBrandCampaignSummary_useCase::class)),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the status property value. The status property
     * @return TenDlcBrandCampaignSummary_status|null
    */
    public function getStatus(): ?TenDlcBrandCampaignSummary_status {
        return $this->status;
    }

    /**
     * Gets the useCase property value. The useCase property
     * @return TenDlcBrandCampaignSummary_useCase|null
    */
    public function getUseCase(): ?TenDlcBrandCampaignSummary_useCase {
        return $this->useCase;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('useCase', $this->getUseCase());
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
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param TenDlcBrandCampaignSummary_status|null $value Value to set for the status property.
    */
    public function setStatus(?TenDlcBrandCampaignSummary_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the useCase property value. The useCase property
     * @param TenDlcBrandCampaignSummary_useCase|null $value Value to set for the useCase property.
    */
    public function setUseCase(?TenDlcBrandCampaignSummary_useCase $value): void {
        $this->useCase = $value;
    }

}
