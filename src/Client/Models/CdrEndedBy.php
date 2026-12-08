<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrEndedBy implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $app Mobile and browser: 'foreground' or 'background', where the app was when it hung up. The desktop app sends none.
    */
    private ?string $app = null;
    
    /**
     * @var string|null $cause Why the softphone hung up, from its X-Hangup-Cause header: an open kebab-case vocabulary ('user', 'system', 'connection-lost', 'transfer', 'park', 'meeting', 'signed-out', 'phone-off', 'shutdown', 'page-unload', 'app-quit', ...). Null when no softphone ended the call (the far end or the network did) or the client sent no cause.
    */
    private ?string $cause = null;
    
    /**
     * @var string|null $client Dashboard softphone: 'desktop' or 'browser'.
    */
    private ?string $client = null;
    
    /**
     * @var string|null $disposition FreeSWITCH's sip_hangup_disposition for the call's first leg (the caller's side): 'recv_bye' when the caller hung up, 'send_bye' when the call was ended toward the caller (the callee hung up, or the platform ended it), 'recv_cancel' / 'send_cancel' / 'recv_refuse' / 'send_refuse' before answer.
    */
    private ?string $disposition = null;
    
    /**
     * @var string|null $route Mobile: the audio route when it hung up ('earpiece', 'speaker', 'wired', 'bluetooth', 'airplay', 'other', 'unknown').
    */
    private ?string $route = null;
    
    /**
     * Instantiates a new CdrEndedBy and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrEndedBy
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrEndedBy {
        return new CdrEndedBy();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the app property value. Mobile and browser: 'foreground' or 'background', where the app was when it hung up. The desktop app sends none.
     * @return string|null
    */
    public function getApp(): ?string {
        return $this->app;
    }

    /**
     * Gets the cause property value. Why the softphone hung up, from its X-Hangup-Cause header: an open kebab-case vocabulary ('user', 'system', 'connection-lost', 'transfer', 'park', 'meeting', 'signed-out', 'phone-off', 'shutdown', 'page-unload', 'app-quit', ...). Null when no softphone ended the call (the far end or the network did) or the client sent no cause.
     * @return string|null
    */
    public function getCause(): ?string {
        return $this->cause;
    }

    /**
     * Gets the client property value. Dashboard softphone: 'desktop' or 'browser'.
     * @return string|null
    */
    public function getClient(): ?string {
        return $this->client;
    }

    /**
     * Gets the disposition property value. FreeSWITCH's sip_hangup_disposition for the call's first leg (the caller's side): 'recv_bye' when the caller hung up, 'send_bye' when the call was ended toward the caller (the callee hung up, or the platform ended it), 'recv_cancel' / 'send_cancel' / 'recv_refuse' / 'send_refuse' before answer.
     * @return string|null
    */
    public function getDisposition(): ?string {
        return $this->disposition;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'app' => fn(ParseNode $n) => $o->setApp($n->getStringValue()),
            'cause' => fn(ParseNode $n) => $o->setCause($n->getStringValue()),
            'client' => fn(ParseNode $n) => $o->setClient($n->getStringValue()),
            'disposition' => fn(ParseNode $n) => $o->setDisposition($n->getStringValue()),
            'route' => fn(ParseNode $n) => $o->setRoute($n->getStringValue()),
        ];
    }

    /**
     * Gets the route property value. Mobile: the audio route when it hung up ('earpiece', 'speaker', 'wired', 'bluetooth', 'airplay', 'other', 'unknown').
     * @return string|null
    */
    public function getRoute(): ?string {
        return $this->route;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('app', $this->getApp());
        $writer->writeStringValue('cause', $this->getCause());
        $writer->writeStringValue('client', $this->getClient());
        $writer->writeStringValue('disposition', $this->getDisposition());
        $writer->writeStringValue('route', $this->getRoute());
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
     * Sets the app property value. Mobile and browser: 'foreground' or 'background', where the app was when it hung up. The desktop app sends none.
     * @param string|null $value Value to set for the app property.
    */
    public function setApp(?string $value): void {
        $this->app = $value;
    }

    /**
     * Sets the cause property value. Why the softphone hung up, from its X-Hangup-Cause header: an open kebab-case vocabulary ('user', 'system', 'connection-lost', 'transfer', 'park', 'meeting', 'signed-out', 'phone-off', 'shutdown', 'page-unload', 'app-quit', ...). Null when no softphone ended the call (the far end or the network did) or the client sent no cause.
     * @param string|null $value Value to set for the cause property.
    */
    public function setCause(?string $value): void {
        $this->cause = $value;
    }

    /**
     * Sets the client property value. Dashboard softphone: 'desktop' or 'browser'.
     * @param string|null $value Value to set for the client property.
    */
    public function setClient(?string $value): void {
        $this->client = $value;
    }

    /**
     * Sets the disposition property value. FreeSWITCH's sip_hangup_disposition for the call's first leg (the caller's side): 'recv_bye' when the caller hung up, 'send_bye' when the call was ended toward the caller (the callee hung up, or the platform ended it), 'recv_cancel' / 'send_cancel' / 'recv_refuse' / 'send_refuse' before answer.
     * @param string|null $value Value to set for the disposition property.
    */
    public function setDisposition(?string $value): void {
        $this->disposition = $value;
    }

    /**
     * Sets the route property value. Mobile: the audio route when it hung up ('earpiece', 'speaker', 'wired', 'bluetooth', 'airplay', 'other', 'unknown').
     * @param string|null $value Value to set for the route property.
    */
    public function setRoute(?string $value): void {
        $this->route = $value;
    }

}
