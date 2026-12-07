<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteRepositoryResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $branch The branch property
    */
    private ?string $branch = null;
    
    /**
     * @var string|null $directory The directory property
    */
    private ?string $directory = null;
    
    /**
     * @var string|null $fullName The fullName property
    */
    private ?string $fullName = null;
    
    /**
     * @var float|null $installationId The installationId property
    */
    private ?float $installationId = null;
    
    /**
     * @var SiteRepositoryPullResponse|null $lastPull The lastPull property
    */
    private ?SiteRepositoryPullResponse $lastPull = null;
    
    /**
     * @var SiteRepositoryPushResponse|null $lastPush The lastPush property
    */
    private ?SiteRepositoryPushResponse $lastPush = null;
    
    /**
     * @var bool|null $pullOnPush The pullOnPush property
    */
    private ?bool $pullOnPush = null;
    
    /**
     * @var bool|null $pushOnPublish The pushOnPublish property
    */
    private ?bool $pushOnPublish = null;
    
    /**
     * Instantiates a new SiteRepositoryResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteRepositoryResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteRepositoryResponse {
        return new SiteRepositoryResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the branch property value. The branch property
     * @return string|null
    */
    public function getBranch(): ?string {
        return $this->branch;
    }

    /**
     * Gets the directory property value. The directory property
     * @return string|null
    */
    public function getDirectory(): ?string {
        return $this->directory;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'branch' => fn(ParseNode $n) => $o->setBranch($n->getStringValue()),
            'directory' => fn(ParseNode $n) => $o->setDirectory($n->getStringValue()),
            'fullName' => fn(ParseNode $n) => $o->setFullName($n->getStringValue()),
            'installationId' => fn(ParseNode $n) => $o->setInstallationId($n->getFloatValue()),
            'lastPull' => fn(ParseNode $n) => $o->setLastPull($n->getObjectValue([SiteRepositoryPullResponse::class, 'createFromDiscriminatorValue'])),
            'lastPush' => fn(ParseNode $n) => $o->setLastPush($n->getObjectValue([SiteRepositoryPushResponse::class, 'createFromDiscriminatorValue'])),
            'pullOnPush' => fn(ParseNode $n) => $o->setPullOnPush($n->getBooleanValue()),
            'pushOnPublish' => fn(ParseNode $n) => $o->setPushOnPublish($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the fullName property value. The fullName property
     * @return string|null
    */
    public function getFullName(): ?string {
        return $this->fullName;
    }

    /**
     * Gets the installationId property value. The installationId property
     * @return float|null
    */
    public function getInstallationId(): ?float {
        return $this->installationId;
    }

    /**
     * Gets the lastPull property value. The lastPull property
     * @return SiteRepositoryPullResponse|null
    */
    public function getLastPull(): ?SiteRepositoryPullResponse {
        return $this->lastPull;
    }

    /**
     * Gets the lastPush property value. The lastPush property
     * @return SiteRepositoryPushResponse|null
    */
    public function getLastPush(): ?SiteRepositoryPushResponse {
        return $this->lastPush;
    }

    /**
     * Gets the pullOnPush property value. The pullOnPush property
     * @return bool|null
    */
    public function getPullOnPush(): ?bool {
        return $this->pullOnPush;
    }

    /**
     * Gets the pushOnPublish property value. The pushOnPublish property
     * @return bool|null
    */
    public function getPushOnPublish(): ?bool {
        return $this->pushOnPublish;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('branch', $this->getBranch());
        $writer->writeStringValue('directory', $this->getDirectory());
        $writer->writeStringValue('fullName', $this->getFullName());
        $writer->writeFloatValue('installationId', $this->getInstallationId());
        $writer->writeObjectValue('lastPull', $this->getLastPull());
        $writer->writeObjectValue('lastPush', $this->getLastPush());
        $writer->writeBooleanValue('pullOnPush', $this->getPullOnPush());
        $writer->writeBooleanValue('pushOnPublish', $this->getPushOnPublish());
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
     * Sets the branch property value. The branch property
     * @param string|null $value Value to set for the branch property.
    */
    public function setBranch(?string $value): void {
        $this->branch = $value;
    }

    /**
     * Sets the directory property value. The directory property
     * @param string|null $value Value to set for the directory property.
    */
    public function setDirectory(?string $value): void {
        $this->directory = $value;
    }

    /**
     * Sets the fullName property value. The fullName property
     * @param string|null $value Value to set for the fullName property.
    */
    public function setFullName(?string $value): void {
        $this->fullName = $value;
    }

    /**
     * Sets the installationId property value. The installationId property
     * @param float|null $value Value to set for the installationId property.
    */
    public function setInstallationId(?float $value): void {
        $this->installationId = $value;
    }

    /**
     * Sets the lastPull property value. The lastPull property
     * @param SiteRepositoryPullResponse|null $value Value to set for the lastPull property.
    */
    public function setLastPull(?SiteRepositoryPullResponse $value): void {
        $this->lastPull = $value;
    }

    /**
     * Sets the lastPush property value. The lastPush property
     * @param SiteRepositoryPushResponse|null $value Value to set for the lastPush property.
    */
    public function setLastPush(?SiteRepositoryPushResponse $value): void {
        $this->lastPush = $value;
    }

    /**
     * Sets the pullOnPush property value. The pullOnPush property
     * @param bool|null $value Value to set for the pullOnPush property.
    */
    public function setPullOnPush(?bool $value): void {
        $this->pullOnPush = $value;
    }

    /**
     * Sets the pushOnPublish property value. The pushOnPublish property
     * @param bool|null $value Value to set for the pushOnPublish property.
    */
    public function setPushOnPublish(?bool $value): void {
        $this->pushOnPublish = $value;
    }

}
