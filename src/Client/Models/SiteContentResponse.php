<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteContentResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $blocksVersion The blocksVersion property
    */
    private ?string $blocksVersion = null;
    
    /**
     * @var float|null $draftVersion The draftVersion property
    */
    private ?float $draftVersion = null;
    
    /**
     * @var SiteContentResponse_footer|null $footer Footer page data
    */
    private ?SiteContentResponse_footer $footer = null;
    
    /**
     * @var SiteContentResponse_header|null $header Header page data
    */
    private ?SiteContentResponse_header $header = null;
    
    /**
     * @var string|null $liveReleaseId The liveReleaseId property
    */
    private ?string $liveReleaseId = null;
    
    /**
     * @var array<SiteContentPackResponse>|null $packs The packs property
    */
    private ?array $packs = null;
    
    /**
     * @var string|null $previewReleaseId The previewReleaseId property
    */
    private ?string $previewReleaseId = null;
    
    /**
     * @var SiteContentShellResponse|null $shell The shell property
    */
    private ?SiteContentShellResponse $shell = null;
    
    /**
     * @var SiteContentResponse_source|null $source The source property
    */
    private ?SiteContentResponse_source $source = null;
    
    /**
     * @var SiteContentResponse_theme|null $theme Design tokens document (contract v2 section 6)
    */
    private ?SiteContentResponse_theme $theme = null;
    
    /**
     * Instantiates a new SiteContentResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteContentResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteContentResponse {
        return new SiteContentResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the blocksVersion property value. The blocksVersion property
     * @return string|null
    */
    public function getBlocksVersion(): ?string {
        return $this->blocksVersion;
    }

    /**
     * Gets the draftVersion property value. The draftVersion property
     * @return float|null
    */
    public function getDraftVersion(): ?float {
        return $this->draftVersion;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'blocksVersion' => fn(ParseNode $n) => $o->setBlocksVersion($n->getStringValue()),
            'draftVersion' => fn(ParseNode $n) => $o->setDraftVersion($n->getFloatValue()),
            'footer' => fn(ParseNode $n) => $o->setFooter($n->getObjectValue([SiteContentResponse_footer::class, 'createFromDiscriminatorValue'])),
            'header' => fn(ParseNode $n) => $o->setHeader($n->getObjectValue([SiteContentResponse_header::class, 'createFromDiscriminatorValue'])),
            'liveReleaseId' => fn(ParseNode $n) => $o->setLiveReleaseId($n->getStringValue()),
            'packs' => fn(ParseNode $n) => $o->setPacks($n->getCollectionOfObjectValues([SiteContentPackResponse::class, 'createFromDiscriminatorValue'])),
            'previewReleaseId' => fn(ParseNode $n) => $o->setPreviewReleaseId($n->getStringValue()),
            'shell' => fn(ParseNode $n) => $o->setShell($n->getObjectValue([SiteContentShellResponse::class, 'createFromDiscriminatorValue'])),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(SiteContentResponse_source::class)),
            'theme' => fn(ParseNode $n) => $o->setTheme($n->getObjectValue([SiteContentResponse_theme::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the footer property value. Footer page data
     * @return SiteContentResponse_footer|null
    */
    public function getFooter(): ?SiteContentResponse_footer {
        return $this->footer;
    }

    /**
     * Gets the header property value. Header page data
     * @return SiteContentResponse_header|null
    */
    public function getHeader(): ?SiteContentResponse_header {
        return $this->header;
    }

    /**
     * Gets the liveReleaseId property value. The liveReleaseId property
     * @return string|null
    */
    public function getLiveReleaseId(): ?string {
        return $this->liveReleaseId;
    }

    /**
     * Gets the packs property value. The packs property
     * @return array<SiteContentPackResponse>|null
    */
    public function getPacks(): ?array {
        return $this->packs;
    }

    /**
     * Gets the previewReleaseId property value. The previewReleaseId property
     * @return string|null
    */
    public function getPreviewReleaseId(): ?string {
        return $this->previewReleaseId;
    }

    /**
     * Gets the shell property value. The shell property
     * @return SiteContentShellResponse|null
    */
    public function getShell(): ?SiteContentShellResponse {
        return $this->shell;
    }

    /**
     * Gets the source property value. The source property
     * @return SiteContentResponse_source|null
    */
    public function getSource(): ?SiteContentResponse_source {
        return $this->source;
    }

    /**
     * Gets the theme property value. Design tokens document (contract v2 section 6)
     * @return SiteContentResponse_theme|null
    */
    public function getTheme(): ?SiteContentResponse_theme {
        return $this->theme;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('blocksVersion', $this->getBlocksVersion());
        $writer->writeFloatValue('draftVersion', $this->getDraftVersion());
        $writer->writeObjectValue('footer', $this->getFooter());
        $writer->writeObjectValue('header', $this->getHeader());
        $writer->writeStringValue('liveReleaseId', $this->getLiveReleaseId());
        $writer->writeCollectionOfObjectValues('packs', $this->getPacks());
        $writer->writeStringValue('previewReleaseId', $this->getPreviewReleaseId());
        $writer->writeObjectValue('shell', $this->getShell());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeObjectValue('theme', $this->getTheme());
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
     * Sets the blocksVersion property value. The blocksVersion property
     * @param string|null $value Value to set for the blocksVersion property.
    */
    public function setBlocksVersion(?string $value): void {
        $this->blocksVersion = $value;
    }

    /**
     * Sets the draftVersion property value. The draftVersion property
     * @param float|null $value Value to set for the draftVersion property.
    */
    public function setDraftVersion(?float $value): void {
        $this->draftVersion = $value;
    }

    /**
     * Sets the footer property value. Footer page data
     * @param SiteContentResponse_footer|null $value Value to set for the footer property.
    */
    public function setFooter(?SiteContentResponse_footer $value): void {
        $this->footer = $value;
    }

    /**
     * Sets the header property value. Header page data
     * @param SiteContentResponse_header|null $value Value to set for the header property.
    */
    public function setHeader(?SiteContentResponse_header $value): void {
        $this->header = $value;
    }

    /**
     * Sets the liveReleaseId property value. The liveReleaseId property
     * @param string|null $value Value to set for the liveReleaseId property.
    */
    public function setLiveReleaseId(?string $value): void {
        $this->liveReleaseId = $value;
    }

    /**
     * Sets the packs property value. The packs property
     * @param array<SiteContentPackResponse>|null $value Value to set for the packs property.
    */
    public function setPacks(?array $value): void {
        $this->packs = $value;
    }

    /**
     * Sets the previewReleaseId property value. The previewReleaseId property
     * @param string|null $value Value to set for the previewReleaseId property.
    */
    public function setPreviewReleaseId(?string $value): void {
        $this->previewReleaseId = $value;
    }

    /**
     * Sets the shell property value. The shell property
     * @param SiteContentShellResponse|null $value Value to set for the shell property.
    */
    public function setShell(?SiteContentShellResponse $value): void {
        $this->shell = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param SiteContentResponse_source|null $value Value to set for the source property.
    */
    public function setSource(?SiteContentResponse_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the theme property value. Design tokens document (contract v2 section 6)
     * @param SiteContentResponse_theme|null $value Value to set for the theme property.
    */
    public function setTheme(?SiteContentResponse_theme $value): void {
        $this->theme = $value;
    }

}
