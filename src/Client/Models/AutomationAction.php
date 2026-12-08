<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationAction implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var AutomationCollectInfoAction|null $collectInfo The collectInfo property
    */
    private ?AutomationCollectInfoAction $collectInfo = null;
    
    /**
     * @var AutomationPillsAction|null $pills The pills property
    */
    private ?AutomationPillsAction $pills = null;
    
    /**
     * @var AutomationProactiveMessageAction|null $proactiveMessage The proactiveMessage property
    */
    private ?AutomationProactiveMessageAction $proactiveMessage = null;
    
    /**
     * @var AutomationRouteAction|null $route The route property
    */
    private ?AutomationRouteAction $route = null;
    
    /**
     * @var AutomationShowArticleAction|null $showArticle The showArticle property
    */
    private ?AutomationShowArticleAction $showArticle = null;
    
    /**
     * @var AutomationAction_type|null $type The type property
    */
    private ?AutomationAction_type $type = null;
    
    /**
     * Instantiates a new AutomationAction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationAction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationAction {
        return new AutomationAction();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the collectInfo property value. The collectInfo property
     * @return AutomationCollectInfoAction|null
    */
    public function getCollectInfo(): ?AutomationCollectInfoAction {
        return $this->collectInfo;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'collectInfo' => fn(ParseNode $n) => $o->setCollectInfo($n->getObjectValue([AutomationCollectInfoAction::class, 'createFromDiscriminatorValue'])),
            'pills' => fn(ParseNode $n) => $o->setPills($n->getObjectValue([AutomationPillsAction::class, 'createFromDiscriminatorValue'])),
            'proactiveMessage' => fn(ParseNode $n) => $o->setProactiveMessage($n->getObjectValue([AutomationProactiveMessageAction::class, 'createFromDiscriminatorValue'])),
            'route' => fn(ParseNode $n) => $o->setRoute($n->getObjectValue([AutomationRouteAction::class, 'createFromDiscriminatorValue'])),
            'showArticle' => fn(ParseNode $n) => $o->setShowArticle($n->getObjectValue([AutomationShowArticleAction::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(AutomationAction_type::class)),
        ];
    }

    /**
     * Gets the pills property value. The pills property
     * @return AutomationPillsAction|null
    */
    public function getPills(): ?AutomationPillsAction {
        return $this->pills;
    }

    /**
     * Gets the proactiveMessage property value. The proactiveMessage property
     * @return AutomationProactiveMessageAction|null
    */
    public function getProactiveMessage(): ?AutomationProactiveMessageAction {
        return $this->proactiveMessage;
    }

    /**
     * Gets the route property value. The route property
     * @return AutomationRouteAction|null
    */
    public function getRoute(): ?AutomationRouteAction {
        return $this->route;
    }

    /**
     * Gets the showArticle property value. The showArticle property
     * @return AutomationShowArticleAction|null
    */
    public function getShowArticle(): ?AutomationShowArticleAction {
        return $this->showArticle;
    }

    /**
     * Gets the type property value. The type property
     * @return AutomationAction_type|null
    */
    public function getType(): ?AutomationAction_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('collectInfo', $this->getCollectInfo());
        $writer->writeObjectValue('pills', $this->getPills());
        $writer->writeObjectValue('proactiveMessage', $this->getProactiveMessage());
        $writer->writeObjectValue('route', $this->getRoute());
        $writer->writeObjectValue('showArticle', $this->getShowArticle());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the collectInfo property value. The collectInfo property
     * @param AutomationCollectInfoAction|null $value Value to set for the collectInfo property.
    */
    public function setCollectInfo(?AutomationCollectInfoAction $value): void {
        $this->collectInfo = $value;
    }

    /**
     * Sets the pills property value. The pills property
     * @param AutomationPillsAction|null $value Value to set for the pills property.
    */
    public function setPills(?AutomationPillsAction $value): void {
        $this->pills = $value;
    }

    /**
     * Sets the proactiveMessage property value. The proactiveMessage property
     * @param AutomationProactiveMessageAction|null $value Value to set for the proactiveMessage property.
    */
    public function setProactiveMessage(?AutomationProactiveMessageAction $value): void {
        $this->proactiveMessage = $value;
    }

    /**
     * Sets the route property value. The route property
     * @param AutomationRouteAction|null $value Value to set for the route property.
    */
    public function setRoute(?AutomationRouteAction $value): void {
        $this->route = $value;
    }

    /**
     * Sets the showArticle property value. The showArticle property
     * @param AutomationShowArticleAction|null $value Value to set for the showArticle property.
    */
    public function setShowArticle(?AutomationShowArticleAction $value): void {
        $this->showArticle = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param AutomationAction_type|null $value Value to set for the type property.
    */
    public function setType(?AutomationAction_type $value): void {
        $this->type = $value;
    }

}
