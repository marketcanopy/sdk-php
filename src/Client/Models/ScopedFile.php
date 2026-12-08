<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ScopedFile implements AdditionalDataHolder, Parsable 
{
    /**
     * @var ScopedFile_access|null $access The access property
    */
    private ?ScopedFile_access $access = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $contentType The contentType property
    */
    private ?string $contentType = null;
    
    /**
     * @var DateTime|null $createdAt When the file record was created
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $fileType The fileType property
    */
    private ?string $fileType = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $originalName The originalName property
    */
    private ?string $originalName = null;
    
    /**
     * @var NormalizedFileRef|null $ref The ref property
    */
    private ?NormalizedFileRef $ref = null;
    
    /**
     * @var string|null $refId The refId property
    */
    private ?string $refId = null;
    
    /**
     * @var ScopedFile_refType|null $refType Reference type
    */
    private ?ScopedFile_refType $refType = null;
    
    /**
     * @var float|null $size The size property
    */
    private ?float $size = null;
    
    /**
     * Instantiates a new ScopedFile and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ScopedFile
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ScopedFile {
        return new ScopedFile();
    }

    /**
     * Gets the access property value. The access property
     * @return ScopedFile_access|null
    */
    public function getAccess(): ?ScopedFile_access {
        return $this->access;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the contentType property value. The contentType property
     * @return string|null
    */
    public function getContentType(): ?string {
        return $this->contentType;
    }

    /**
     * Gets the createdAt property value. When the file record was created
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'access' => fn(ParseNode $n) => $o->setAccess($n->getEnumValue(ScopedFile_access::class)),
            'contentType' => fn(ParseNode $n) => $o->setContentType($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'fileType' => fn(ParseNode $n) => $o->setFileType($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'originalName' => fn(ParseNode $n) => $o->setOriginalName($n->getStringValue()),
            'ref' => fn(ParseNode $n) => $o->setRef($n->getObjectValue([NormalizedFileRef::class, 'createFromDiscriminatorValue'])),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getStringValue()),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(ScopedFile_refType::class)),
            'size' => fn(ParseNode $n) => $o->setSize($n->getFloatValue()),
        ];
    }

    /**
     * Gets the fileType property value. The fileType property
     * @return string|null
    */
    public function getFileType(): ?string {
        return $this->fileType;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the originalName property value. The originalName property
     * @return string|null
    */
    public function getOriginalName(): ?string {
        return $this->originalName;
    }

    /**
     * Gets the ref property value. The ref property
     * @return NormalizedFileRef|null
    */
    public function getRef(): ?NormalizedFileRef {
        return $this->ref;
    }

    /**
     * Gets the refId property value. The refId property
     * @return string|null
    */
    public function getRefId(): ?string {
        return $this->refId;
    }

    /**
     * Gets the refType property value. Reference type
     * @return ScopedFile_refType|null
    */
    public function getRefType(): ?ScopedFile_refType {
        return $this->refType;
    }

    /**
     * Gets the size property value. The size property
     * @return float|null
    */
    public function getSize(): ?float {
        return $this->size;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('access', $this->getAccess());
        $writer->writeStringValue('contentType', $this->getContentType());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('fileType', $this->getFileType());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('originalName', $this->getOriginalName());
        $writer->writeObjectValue('ref', $this->getRef());
        $writer->writeStringValue('refId', $this->getRefId());
        $writer->writeEnumValue('refType', $this->getRefType());
        $writer->writeFloatValue('size', $this->getSize());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the access property value. The access property
     * @param ScopedFile_access|null $value Value to set for the access property.
    */
    public function setAccess(?ScopedFile_access $value): void {
        $this->access = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the contentType property value. The contentType property
     * @param string|null $value Value to set for the contentType property.
    */
    public function setContentType(?string $value): void {
        $this->contentType = $value;
    }

    /**
     * Sets the createdAt property value. When the file record was created
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the fileType property value. The fileType property
     * @param string|null $value Value to set for the fileType property.
    */
    public function setFileType(?string $value): void {
        $this->fileType = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the originalName property value. The originalName property
     * @param string|null $value Value to set for the originalName property.
    */
    public function setOriginalName(?string $value): void {
        $this->originalName = $value;
    }

    /**
     * Sets the ref property value. The ref property
     * @param NormalizedFileRef|null $value Value to set for the ref property.
    */
    public function setRef(?NormalizedFileRef $value): void {
        $this->ref = $value;
    }

    /**
     * Sets the refId property value. The refId property
     * @param string|null $value Value to set for the refId property.
    */
    public function setRefId(?string $value): void {
        $this->refId = $value;
    }

    /**
     * Sets the refType property value. Reference type
     * @param ScopedFile_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?ScopedFile_refType $value): void {
        $this->refType = $value;
    }

    /**
     * Sets the size property value. The size property
     * @param float|null $value Value to set for the size property.
    */
    public function setSize(?float $value): void {
        $this->size = $value;
    }

}
