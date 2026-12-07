<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class SiteSeoPageResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $auto The auto property
    */
    private ?bool $auto = null;
    
    /**
     * @var string|null $canonical The canonical property
    */
    private ?string $canonical = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var array<string>|null $focusKeywordIds The focusKeywordIds property
    */
    private ?array $focusKeywordIds = null;
    
    /**
     * @var bool|null $noindex The noindex property
    */
    private ?bool $noindex = null;
    
    /**
     * @var SiteSeoPageOpenGraphResponse|null $openGraph The openGraph property
    */
    private ?SiteSeoPageOpenGraphResponse $openGraph = null;
    
    /**
     * @var string|null $path The path property
    */
    private ?string $path = null;
    
    /**
     * @var SiteSeoPageResponse_schemaType|null $schemaType The schemaType property
    */
    private ?SiteSeoPageResponse_schemaType $schemaType = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var SiteActorResponse|null $updatedBy The updatedBy property
    */
    private ?SiteActorResponse $updatedBy = null;
    
    /**
     * Instantiates a new SiteSeoPageResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteSeoPageResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteSeoPageResponse {
        return new SiteSeoPageResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the auto property value. The auto property
     * @return bool|null
    */
    public function getAuto(): ?bool {
        return $this->auto;
    }

    /**
     * Gets the canonical property value. The canonical property
     * @return string|null
    */
    public function getCanonical(): ?string {
        return $this->canonical;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'auto' => fn(ParseNode $n) => $o->setAuto($n->getBooleanValue()),
            'canonical' => fn(ParseNode $n) => $o->setCanonical($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'focusKeywordIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setFocusKeywordIds($val);
            },
            'noindex' => fn(ParseNode $n) => $o->setNoindex($n->getBooleanValue()),
            'openGraph' => fn(ParseNode $n) => $o->setOpenGraph($n->getObjectValue([SiteSeoPageOpenGraphResponse::class, 'createFromDiscriminatorValue'])),
            'path' => fn(ParseNode $n) => $o->setPath($n->getStringValue()),
            'schemaType' => fn(ParseNode $n) => $o->setSchemaType($n->getEnumValue(SiteSeoPageResponse_schemaType::class)),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getObjectValue([SiteActorResponse::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the focusKeywordIds property value. The focusKeywordIds property
     * @return array<string>|null
    */
    public function getFocusKeywordIds(): ?array {
        return $this->focusKeywordIds;
    }

    /**
     * Gets the noindex property value. The noindex property
     * @return bool|null
    */
    public function getNoindex(): ?bool {
        return $this->noindex;
    }

    /**
     * Gets the openGraph property value. The openGraph property
     * @return SiteSeoPageOpenGraphResponse|null
    */
    public function getOpenGraph(): ?SiteSeoPageOpenGraphResponse {
        return $this->openGraph;
    }

    /**
     * Gets the path property value. The path property
     * @return string|null
    */
    public function getPath(): ?string {
        return $this->path;
    }

    /**
     * Gets the schemaType property value. The schemaType property
     * @return SiteSeoPageResponse_schemaType|null
    */
    public function getSchemaType(): ?SiteSeoPageResponse_schemaType {
        return $this->schemaType;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the updatedBy property value. The updatedBy property
     * @return SiteActorResponse|null
    */
    public function getUpdatedBy(): ?SiteActorResponse {
        return $this->updatedBy;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('auto', $this->getAuto());
        $writer->writeStringValue('canonical', $this->getCanonical());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeCollectionOfPrimitiveValues('focusKeywordIds', $this->getFocusKeywordIds());
        $writer->writeBooleanValue('noindex', $this->getNoindex());
        $writer->writeObjectValue('openGraph', $this->getOpenGraph());
        $writer->writeStringValue('path', $this->getPath());
        $writer->writeEnumValue('schemaType', $this->getSchemaType());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeObjectValue('updatedBy', $this->getUpdatedBy());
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
     * Sets the auto property value. The auto property
     * @param bool|null $value Value to set for the auto property.
    */
    public function setAuto(?bool $value): void {
        $this->auto = $value;
    }

    /**
     * Sets the canonical property value. The canonical property
     * @param string|null $value Value to set for the canonical property.
    */
    public function setCanonical(?string $value): void {
        $this->canonical = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the focusKeywordIds property value. The focusKeywordIds property
     * @param array<string>|null $value Value to set for the focusKeywordIds property.
    */
    public function setFocusKeywordIds(?array $value): void {
        $this->focusKeywordIds = $value;
    }

    /**
     * Sets the noindex property value. The noindex property
     * @param bool|null $value Value to set for the noindex property.
    */
    public function setNoindex(?bool $value): void {
        $this->noindex = $value;
    }

    /**
     * Sets the openGraph property value. The openGraph property
     * @param SiteSeoPageOpenGraphResponse|null $value Value to set for the openGraph property.
    */
    public function setOpenGraph(?SiteSeoPageOpenGraphResponse $value): void {
        $this->openGraph = $value;
    }

    /**
     * Sets the path property value. The path property
     * @param string|null $value Value to set for the path property.
    */
    public function setPath(?string $value): void {
        $this->path = $value;
    }

    /**
     * Sets the schemaType property value. The schemaType property
     * @param SiteSeoPageResponse_schemaType|null $value Value to set for the schemaType property.
    */
    public function setSchemaType(?SiteSeoPageResponse_schemaType $value): void {
        $this->schemaType = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updatedBy property value. The updatedBy property
     * @param SiteActorResponse|null $value Value to set for the updatedBy property.
    */
    public function setUpdatedBy(?SiteActorResponse $value): void {
        $this->updatedBy = $value;
    }

}
