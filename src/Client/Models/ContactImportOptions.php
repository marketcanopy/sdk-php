<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ContactImportOptions implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $defaultCountry Country a phone number without a + prefix is read in
    */
    private ?string $defaultCountry = null;
    
    /**
     * @var array<ContactImportOptions_matchOn>|null $matchOn Which key wins when a row matches different contacts; default externalId, email, phone
    */
    private ?array $matchOn = null;
    
    /**
     * @var array<ContactImportOptions_overwrite>|null $overwrite Fields that replace a value an existing contact already has; every other field only fills blanks
    */
    private ?array $overwrite = null;
    
    /**
     * @var ContactImportOptions_source|null $source The source property
    */
    private ?ContactImportOptions_source $source = null;
    
    /**
     * @var ContactImportSubscribeOptions|null $subscribe Subscribe every row with an email to a subscription type, with consent you attest to. Needs email_preferences.patch.
    */
    private ?ContactImportSubscribeOptions $subscribe = null;
    
    /**
     * @var array<string>|null $tags Tag names added to every imported contact
    */
    private ?array $tags = null;
    
    /**
     * Instantiates a new ContactImportOptions and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDefaultCountry('US');
        $this->setSource(new ContactImportOptions_source('file'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactImportOptions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactImportOptions {
        return new ContactImportOptions();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaultCountry property value. Country a phone number without a + prefix is read in
     * @return string|null
    */
    public function getDefaultCountry(): ?string {
        return $this->defaultCountry;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'defaultCountry' => fn(ParseNode $n) => $o->setDefaultCountry($n->getStringValue()),
            'matchOn' => fn(ParseNode $n) => $o->setMatchOn($n->getCollectionOfEnumValues(ContactImportOptions_matchOn::class)),
            'overwrite' => fn(ParseNode $n) => $o->setOverwrite($n->getCollectionOfEnumValues(ContactImportOptions_overwrite::class)),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(ContactImportOptions_source::class)),
            'subscribe' => fn(ParseNode $n) => $o->setSubscribe($n->getObjectValue([ContactImportSubscribeOptions::class, 'createFromDiscriminatorValue'])),
            'tags' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTags($val);
            },
        ];
    }

    /**
     * Gets the matchOn property value. Which key wins when a row matches different contacts; default externalId, email, phone
     * @return array<ContactImportOptions_matchOn>|null
    */
    public function getMatchOn(): ?array {
        return $this->matchOn;
    }

    /**
     * Gets the overwrite property value. Fields that replace a value an existing contact already has; every other field only fills blanks
     * @return array<ContactImportOptions_overwrite>|null
    */
    public function getOverwrite(): ?array {
        return $this->overwrite;
    }

    /**
     * Gets the source property value. The source property
     * @return ContactImportOptions_source|null
    */
    public function getSource(): ?ContactImportOptions_source {
        return $this->source;
    }

    /**
     * Gets the subscribe property value. Subscribe every row with an email to a subscription type, with consent you attest to. Needs email_preferences.patch.
     * @return ContactImportSubscribeOptions|null
    */
    public function getSubscribe(): ?ContactImportSubscribeOptions {
        return $this->subscribe;
    }

    /**
     * Gets the tags property value. Tag names added to every imported contact
     * @return array<string>|null
    */
    public function getTags(): ?array {
        return $this->tags;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('defaultCountry', $this->getDefaultCountry());
        $writer->writeCollectionOfEnumValues('matchOn', $this->getMatchOn());
        $writer->writeCollectionOfEnumValues('overwrite', $this->getOverwrite());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeObjectValue('subscribe', $this->getSubscribe());
        $writer->writeCollectionOfPrimitiveValues('tags', $this->getTags());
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
     * Sets the defaultCountry property value. Country a phone number without a + prefix is read in
     * @param string|null $value Value to set for the defaultCountry property.
    */
    public function setDefaultCountry(?string $value): void {
        $this->defaultCountry = $value;
    }

    /**
     * Sets the matchOn property value. Which key wins when a row matches different contacts; default externalId, email, phone
     * @param array<ContactImportOptions_matchOn>|null $value Value to set for the matchOn property.
    */
    public function setMatchOn(?array $value): void {
        $this->matchOn = $value;
    }

    /**
     * Sets the overwrite property value. Fields that replace a value an existing contact already has; every other field only fills blanks
     * @param array<ContactImportOptions_overwrite>|null $value Value to set for the overwrite property.
    */
    public function setOverwrite(?array $value): void {
        $this->overwrite = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param ContactImportOptions_source|null $value Value to set for the source property.
    */
    public function setSource(?ContactImportOptions_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the subscribe property value. Subscribe every row with an email to a subscription type, with consent you attest to. Needs email_preferences.patch.
     * @param ContactImportSubscribeOptions|null $value Value to set for the subscribe property.
    */
    public function setSubscribe(?ContactImportSubscribeOptions $value): void {
        $this->subscribe = $value;
    }

    /**
     * Sets the tags property value. Tag names added to every imported contact
     * @param array<string>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

}
