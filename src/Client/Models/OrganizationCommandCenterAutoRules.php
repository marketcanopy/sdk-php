<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class OrganizationCommandCenterAutoRules implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $allow The allow property
    */
    private ?array $allow = null;
    
    /**
     * @var array<string>|null $environment The environment property
    */
    private ?array $environment = null;
    
    /**
     * @var array<string>|null $hardDeny The hardDeny property
    */
    private ?array $hardDeny = null;
    
    /**
     * @var array<string>|null $softDeny The softDeny property
    */
    private ?array $softDeny = null;
    
    /**
     * Instantiates a new OrganizationCommandCenterAutoRules and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationCommandCenterAutoRules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationCommandCenterAutoRules {
        return new OrganizationCommandCenterAutoRules();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the allow property value. The allow property
     * @return array<string>|null
    */
    public function getAllow(): ?array {
        return $this->allow;
    }

    /**
     * Gets the environment property value. The environment property
     * @return array<string>|null
    */
    public function getEnvironment(): ?array {
        return $this->environment;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'allow' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAllow($val);
            },
            'environment' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setEnvironment($val);
            },
            'hardDeny' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setHardDeny($val);
            },
            'softDeny' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setSoftDeny($val);
            },
        ];
    }

    /**
     * Gets the hardDeny property value. The hardDeny property
     * @return array<string>|null
    */
    public function getHardDeny(): ?array {
        return $this->hardDeny;
    }

    /**
     * Gets the softDeny property value. The softDeny property
     * @return array<string>|null
    */
    public function getSoftDeny(): ?array {
        return $this->softDeny;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('allow', $this->getAllow());
        $writer->writeCollectionOfPrimitiveValues('environment', $this->getEnvironment());
        $writer->writeCollectionOfPrimitiveValues('hardDeny', $this->getHardDeny());
        $writer->writeCollectionOfPrimitiveValues('softDeny', $this->getSoftDeny());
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
     * Sets the allow property value. The allow property
     * @param array<string>|null $value Value to set for the allow property.
    */
    public function setAllow(?array $value): void {
        $this->allow = $value;
    }

    /**
     * Sets the environment property value. The environment property
     * @param array<string>|null $value Value to set for the environment property.
    */
    public function setEnvironment(?array $value): void {
        $this->environment = $value;
    }

    /**
     * Sets the hardDeny property value. The hardDeny property
     * @param array<string>|null $value Value to set for the hardDeny property.
    */
    public function setHardDeny(?array $value): void {
        $this->hardDeny = $value;
    }

    /**
     * Sets the softDeny property value. The softDeny property
     * @param array<string>|null $value Value to set for the softDeny property.
    */
    public function setSoftDeny(?array $value): void {
        $this->softDeny = $value;
    }

}
