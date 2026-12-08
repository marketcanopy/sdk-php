<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class OrganizationAiSettings_allowedProviders extends Enum {
    public const OPENAI = "openai";
    public const ANTHROPIC = "anthropic";
    public const GOOGLE = "google";
    public const XAI = "xai";
    public const AZURE = "azure";
    public const DEEPSEEK = "deepseek";
    public const ZAI = "zai";
    public const ZAI_CODING_PLAN = "zai-coding-plan";
    public const MOONSHOT = "moonshot";
    public const OPENROUTER = "openrouter";
    public const TOGETHER = "together";
    public const FIREWORKS = "fireworks";
    public const DEEPINFRA = "deepinfra";
    public const GROQ = "groq";
    public const VERCEL_GATEWAY = "vercel-gateway";
}
