<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrMediaCapabilities implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $audio The audio property
    */
    private ?bool $audio = null;
    
    /**
     * @var bool|null $pstn The pstn property
    */
    private ?bool $pstn = null;
    
    /**
     * @var bool|null $screen The screen property
    */
    private ?bool $screen = null;
    
    /**
     * @var bool|null $video The video property
    */
    private ?bool $video = null;
    
    /**
     * Instantiates a new CdrMediaCapabilities and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAudio(false);
        $this->setPstn(false);
        $this->setScreen(false);
        $this->setVideo(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrMediaCapabilities
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrMediaCapabilities {
        return new CdrMediaCapabilities();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the audio property value. The audio property
     * @return bool|null
    */
    public function getAudio(): ?bool {
        return $this->audio;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'audio' => fn(ParseNode $n) => $o->setAudio($n->getBooleanValue()),
            'pstn' => fn(ParseNode $n) => $o->setPstn($n->getBooleanValue()),
            'screen' => fn(ParseNode $n) => $o->setScreen($n->getBooleanValue()),
            'video' => fn(ParseNode $n) => $o->setVideo($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the pstn property value. The pstn property
     * @return bool|null
    */
    public function getPstn(): ?bool {
        return $this->pstn;
    }

    /**
     * Gets the screen property value. The screen property
     * @return bool|null
    */
    public function getScreen(): ?bool {
        return $this->screen;
    }

    /**
     * Gets the video property value. The video property
     * @return bool|null
    */
    public function getVideo(): ?bool {
        return $this->video;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('audio', $this->getAudio());
        $writer->writeBooleanValue('pstn', $this->getPstn());
        $writer->writeBooleanValue('screen', $this->getScreen());
        $writer->writeBooleanValue('video', $this->getVideo());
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
     * Sets the audio property value. The audio property
     * @param bool|null $value Value to set for the audio property.
    */
    public function setAudio(?bool $value): void {
        $this->audio = $value;
    }

    /**
     * Sets the pstn property value. The pstn property
     * @param bool|null $value Value to set for the pstn property.
    */
    public function setPstn(?bool $value): void {
        $this->pstn = $value;
    }

    /**
     * Sets the screen property value. The screen property
     * @param bool|null $value Value to set for the screen property.
    */
    public function setScreen(?bool $value): void {
        $this->screen = $value;
    }

    /**
     * Sets the video property value. The video property
     * @param bool|null $value Value to set for the video property.
    */
    public function setVideo(?bool $value): void {
        $this->video = $value;
    }

}
