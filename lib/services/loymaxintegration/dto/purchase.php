<?php

namespace Saray\Loymax\Services\LoymaxIntegration\Dto;

class Purchase
{
    public function __construct(
        private int $orderId,
        private string $prefix,
        private string $chequeDate,
    )
    {
    }

    public function __toString()
    {
        return $this->prefix . $this->orderId;
    }

    public function getOrderId(): int
    {
        return $this->orderId;
    }

    public function getPrefix(): string
    {
        return $this->prefix;
    }

    public function getChequeDate(): string
    {
        return $this->chequeDate;
    }
}
