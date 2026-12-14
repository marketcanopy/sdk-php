<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateTenDlcBrand implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $city The city property
    */
    private ?string $city = null;
    
    /**
     * @var string|null $displayName The displayName property
    */
    private ?string $displayName = null;
    
    /**
     * @var string|null $ein The ein property
    */
    private ?string $ein = null;
    
    /**
     * @var CreateTenDlcBrand_legalForm|null $legalForm The legalForm property
    */
    private ?CreateTenDlcBrand_legalForm $legalForm = null;
    
    /**
     * @var string|null $legalName The legalName property
    */
    private ?string $legalName = null;
    
    /**
     * @var bool|null $mock The mock property
    */
    private ?bool $mock = null;
    
    /**
     * @var string|null $organizationId Reviewers only: the customer organization the brand is registered under. Defaults to the active organization.
    */
    private ?string $organizationId = null;
    
    /**
     * @var TenDlcPaymentInput|null $payment Required to submit (not for a draft or a mock brand): how to pay the registration fee
    */
    private ?TenDlcPaymentInput $payment = null;
    
    /**
     * @var string|null $phone The brand's support phone, filed with the registry. Defaults to the creator's profile phone.
    */
    private ?string $phone = null;
    
    /**
     * @var string|null $state The state property
    */
    private ?string $state = null;
    
    /**
     * @var string|null $stockExchange The stockExchange property
    */
    private ?string $stockExchange = null;
    
    /**
     * @var string|null $stockSymbol The stockSymbol property
    */
    private ?string $stockSymbol = null;
    
    /**
     * @var string|null $street The street property
    */
    private ?string $street = null;
    
    /**
     * @var string|null $vertical The vertical property
    */
    private ?string $vertical = null;
    
    /**
     * @var string|null $website The website property
    */
    private ?string $website = null;
    
    /**
     * @var string|null $zip The zip property
    */
    private ?string $zip = null;
    
    /**
     * Instantiates a new CreateTenDlcBrand and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setMock(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateTenDlcBrand
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateTenDlcBrand {
        return new CreateTenDlcBrand();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the city property value. The city property
     * @return string|null
    */
    public function getCity(): ?string {
        return $this->city;
    }

    /**
     * Gets the displayName property value. The displayName property
     * @return string|null
    */
    public function getDisplayName(): ?string {
        return $this->displayName;
    }

    /**
     * Gets the ein property value. The ein property
     * @return string|null
    */
    public function getEin(): ?string {
        return $this->ein;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'city' => fn(ParseNode $n) => $o->setCity($n->getStringValue()),
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
            'ein' => fn(ParseNode $n) => $o->setEin($n->getStringValue()),
            'legalForm' => fn(ParseNode $n) => $o->setLegalForm($n->getEnumValue(CreateTenDlcBrand_legalForm::class)),
            'legalName' => fn(ParseNode $n) => $o->setLegalName($n->getStringValue()),
            'mock' => fn(ParseNode $n) => $o->setMock($n->getBooleanValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([TenDlcPaymentInput::class, 'createFromDiscriminatorValue'])),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getStringValue()),
            'stockExchange' => fn(ParseNode $n) => $o->setStockExchange($n->getStringValue()),
            'stockSymbol' => fn(ParseNode $n) => $o->setStockSymbol($n->getStringValue()),
            'street' => fn(ParseNode $n) => $o->setStreet($n->getStringValue()),
            'vertical' => fn(ParseNode $n) => $o->setVertical($n->getStringValue()),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getStringValue()),
            'zip' => fn(ParseNode $n) => $o->setZip($n->getStringValue()),
        ];
    }

    /**
     * Gets the legalForm property value. The legalForm property
     * @return CreateTenDlcBrand_legalForm|null
    */
    public function getLegalForm(): ?CreateTenDlcBrand_legalForm {
        return $this->legalForm;
    }

    /**
     * Gets the legalName property value. The legalName property
     * @return string|null
    */
    public function getLegalName(): ?string {
        return $this->legalName;
    }

    /**
     * Gets the mock property value. The mock property
     * @return bool|null
    */
    public function getMock(): ?bool {
        return $this->mock;
    }

    /**
     * Gets the organizationId property value. Reviewers only: the customer organization the brand is registered under. Defaults to the active organization.
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the payment property value. Required to submit (not for a draft or a mock brand): how to pay the registration fee
     * @return TenDlcPaymentInput|null
    */
    public function getPayment(): ?TenDlcPaymentInput {
        return $this->payment;
    }

    /**
     * Gets the phone property value. The brand's support phone, filed with the registry. Defaults to the creator's profile phone.
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the state property value. The state property
     * @return string|null
    */
    public function getState(): ?string {
        return $this->state;
    }

    /**
     * Gets the stockExchange property value. The stockExchange property
     * @return string|null
    */
    public function getStockExchange(): ?string {
        return $this->stockExchange;
    }

    /**
     * Gets the stockSymbol property value. The stockSymbol property
     * @return string|null
    */
    public function getStockSymbol(): ?string {
        return $this->stockSymbol;
    }

    /**
     * Gets the street property value. The street property
     * @return string|null
    */
    public function getStreet(): ?string {
        return $this->street;
    }

    /**
     * Gets the vertical property value. The vertical property
     * @return string|null
    */
    public function getVertical(): ?string {
        return $this->vertical;
    }

    /**
     * Gets the website property value. The website property
     * @return string|null
    */
    public function getWebsite(): ?string {
        return $this->website;
    }

    /**
     * Gets the zip property value. The zip property
     * @return string|null
    */
    public function getZip(): ?string {
        return $this->zip;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('city', $this->getCity());
        $writer->writeStringValue('displayName', $this->getDisplayName());
        $writer->writeStringValue('ein', $this->getEin());
        $writer->writeEnumValue('legalForm', $this->getLegalForm());
        $writer->writeStringValue('legalName', $this->getLegalName());
        $writer->writeBooleanValue('mock', $this->getMock());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeStringValue('state', $this->getState());
        $writer->writeStringValue('stockExchange', $this->getStockExchange());
        $writer->writeStringValue('stockSymbol', $this->getStockSymbol());
        $writer->writeStringValue('street', $this->getStreet());
        $writer->writeStringValue('vertical', $this->getVertical());
        $writer->writeStringValue('website', $this->getWebsite());
        $writer->writeStringValue('zip', $this->getZip());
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
     * Sets the city property value. The city property
     * @param string|null $value Value to set for the city property.
    */
    public function setCity(?string $value): void {
        $this->city = $value;
    }

    /**
     * Sets the displayName property value. The displayName property
     * @param string|null $value Value to set for the displayName property.
    */
    public function setDisplayName(?string $value): void {
        $this->displayName = $value;
    }

    /**
     * Sets the ein property value. The ein property
     * @param string|null $value Value to set for the ein property.
    */
    public function setEin(?string $value): void {
        $this->ein = $value;
    }

    /**
     * Sets the legalForm property value. The legalForm property
     * @param CreateTenDlcBrand_legalForm|null $value Value to set for the legalForm property.
    */
    public function setLegalForm(?CreateTenDlcBrand_legalForm $value): void {
        $this->legalForm = $value;
    }

    /**
     * Sets the legalName property value. The legalName property
     * @param string|null $value Value to set for the legalName property.
    */
    public function setLegalName(?string $value): void {
        $this->legalName = $value;
    }

    /**
     * Sets the mock property value. The mock property
     * @param bool|null $value Value to set for the mock property.
    */
    public function setMock(?bool $value): void {
        $this->mock = $value;
    }

    /**
     * Sets the organizationId property value. Reviewers only: the customer organization the brand is registered under. Defaults to the active organization.
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the payment property value. Required to submit (not for a draft or a mock brand): how to pay the registration fee
     * @param TenDlcPaymentInput|null $value Value to set for the payment property.
    */
    public function setPayment(?TenDlcPaymentInput $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the phone property value. The brand's support phone, filed with the registry. Defaults to the creator's profile phone.
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param string|null $value Value to set for the state property.
    */
    public function setState(?string $value): void {
        $this->state = $value;
    }

    /**
     * Sets the stockExchange property value. The stockExchange property
     * @param string|null $value Value to set for the stockExchange property.
    */
    public function setStockExchange(?string $value): void {
        $this->stockExchange = $value;
    }

    /**
     * Sets the stockSymbol property value. The stockSymbol property
     * @param string|null $value Value to set for the stockSymbol property.
    */
    public function setStockSymbol(?string $value): void {
        $this->stockSymbol = $value;
    }

    /**
     * Sets the street property value. The street property
     * @param string|null $value Value to set for the street property.
    */
    public function setStreet(?string $value): void {
        $this->street = $value;
    }

    /**
     * Sets the vertical property value. The vertical property
     * @param string|null $value Value to set for the vertical property.
    */
    public function setVertical(?string $value): void {
        $this->vertical = $value;
    }

    /**
     * Sets the website property value. The website property
     * @param string|null $value Value to set for the website property.
    */
    public function setWebsite(?string $value): void {
        $this->website = $value;
    }

    /**
     * Sets the zip property value. The zip property
     * @param string|null $value Value to set for the zip property.
    */
    public function setZip(?string $value): void {
        $this->zip = $value;
    }

}
