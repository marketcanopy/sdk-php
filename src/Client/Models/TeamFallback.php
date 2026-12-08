<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TeamFallback implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TeamFallback_kind|null $kind The kind property
    */
    private ?TeamFallback_kind $kind = null;
    
    /**
     * @var string|null $teamId Target team when kind is "team" (ref: Team)
    */
    private ?string $teamId = null;
    
    /**
     * Instantiates a new TeamFallback and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setKind(new TeamFallback_kind('queue'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TeamFallback
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TeamFallback {
        return new TeamFallback();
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
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(TeamFallback_kind::class)),
            'teamId' => fn(ParseNode $n) => $o->setTeamId($n->getStringValue()),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return TeamFallback_kind|null
    */
    public function getKind(): ?TeamFallback_kind {
        return $this->kind;
    }

    /**
     * Gets the teamId property value. Target team when kind is "team" (ref: Team)
     * @return string|null
    */
    public function getTeamId(): ?string {
        return $this->teamId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('teamId', $this->getTeamId());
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
     * Sets the kind property value. The kind property
     * @param TeamFallback_kind|null $value Value to set for the kind property.
    */
    public function setKind(?TeamFallback_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the teamId property value. Target team when kind is "team" (ref: Team)
     * @param string|null $value Value to set for the teamId property.
    */
    public function setTeamId(?string $value): void {
        $this->teamId = $value;
    }

}
