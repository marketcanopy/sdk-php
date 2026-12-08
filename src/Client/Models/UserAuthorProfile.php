<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserAuthorProfile implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $bio The bio property
    */
    private ?string $bio = null;
    
    /**
     * @var string|null $linkedin The linkedin property
    */
    private ?string $linkedin = null;
    
    /**
     * @var bool|null $showPhoto Whether articles the person is credited on show their profile photo
    */
    private ?bool $showPhoto = null;
    
    /**
     * @var string|null $website The website property
    */
    private ?string $website = null;
    
    /**
     * @var string|null $x The x property
    */
    private ?string $x = null;
    
    /**
     * Instantiates a new UserAuthorProfile and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserAuthorProfile
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserAuthorProfile {
        return new UserAuthorProfile();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bio property value. The bio property
     * @return string|null
    */
    public function getBio(): ?string {
        return $this->bio;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bio' => fn(ParseNode $n) => $o->setBio($n->getStringValue()),
            'linkedin' => fn(ParseNode $n) => $o->setLinkedin($n->getStringValue()),
            'showPhoto' => fn(ParseNode $n) => $o->setShowPhoto($n->getBooleanValue()),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getStringValue()),
            'x' => fn(ParseNode $n) => $o->setX($n->getStringValue()),
        ];
    }

    /**
     * Gets the linkedin property value. The linkedin property
     * @return string|null
    */
    public function getLinkedin(): ?string {
        return $this->linkedin;
    }

    /**
     * Gets the showPhoto property value. Whether articles the person is credited on show their profile photo
     * @return bool|null
    */
    public function getShowPhoto(): ?bool {
        return $this->showPhoto;
    }

    /**
     * Gets the website property value. The website property
     * @return string|null
    */
    public function getWebsite(): ?string {
        return $this->website;
    }

    /**
     * Gets the x property value. The x property
     * @return string|null
    */
    public function getX(): ?string {
        return $this->x;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('bio', $this->getBio());
        $writer->writeStringValue('linkedin', $this->getLinkedin());
        $writer->writeBooleanValue('showPhoto', $this->getShowPhoto());
        $writer->writeStringValue('website', $this->getWebsite());
        $writer->writeStringValue('x', $this->getX());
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
     * Sets the bio property value. The bio property
     * @param string|null $value Value to set for the bio property.
    */
    public function setBio(?string $value): void {
        $this->bio = $value;
    }

    /**
     * Sets the linkedin property value. The linkedin property
     * @param string|null $value Value to set for the linkedin property.
    */
    public function setLinkedin(?string $value): void {
        $this->linkedin = $value;
    }

    /**
     * Sets the showPhoto property value. Whether articles the person is credited on show their profile photo
     * @param bool|null $value Value to set for the showPhoto property.
    */
    public function setShowPhoto(?bool $value): void {
        $this->showPhoto = $value;
    }

    /**
     * Sets the website property value. The website property
     * @param string|null $value Value to set for the website property.
    */
    public function setWebsite(?string $value): void {
        $this->website = $value;
    }

    /**
     * Sets the x property value. The x property
     * @param string|null $value Value to set for the x property.
    */
    public function setX(?string $value): void {
        $this->x = $value;
    }

}
