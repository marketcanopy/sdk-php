<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateDirectChannelDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $memberId The other participant (a user id, or an assistant profile id)
    */
    private ?string $memberId = null;
    
    /**
     * @var CreateDirectChannelDto_memberKind|null $memberKind The memberKind property
    */
    private ?CreateDirectChannelDto_memberKind $memberKind = null;
    
    /**
     * Instantiates a new CreateDirectChannelDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setMemberKind(new CreateDirectChannelDto_memberKind('User'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateDirectChannelDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateDirectChannelDto {
        return new CreateDirectChannelDto();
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
            'memberId' => fn(ParseNode $n) => $o->setMemberId($n->getStringValue()),
            'memberKind' => fn(ParseNode $n) => $o->setMemberKind($n->getEnumValue(CreateDirectChannelDto_memberKind::class)),
        ];
    }

    /**
     * Gets the memberId property value. The other participant (a user id, or an assistant profile id)
     * @return string|null
    */
    public function getMemberId(): ?string {
        return $this->memberId;
    }

    /**
     * Gets the memberKind property value. The memberKind property
     * @return CreateDirectChannelDto_memberKind|null
    */
    public function getMemberKind(): ?CreateDirectChannelDto_memberKind {
        return $this->memberKind;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('memberId', $this->getMemberId());
        $writer->writeEnumValue('memberKind', $this->getMemberKind());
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
     * Sets the memberId property value. The other participant (a user id, or an assistant profile id)
     * @param string|null $value Value to set for the memberId property.
    */
    public function setMemberId(?string $value): void {
        $this->memberId = $value;
    }

    /**
     * Sets the memberKind property value. The memberKind property
     * @param CreateDirectChannelDto_memberKind|null $value Value to set for the memberKind property.
    */
    public function setMemberKind(?CreateDirectChannelDto_memberKind $value): void {
        $this->memberKind = $value;
    }

}
