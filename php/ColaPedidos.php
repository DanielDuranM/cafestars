<?php

final class ColaPedidos
{
    private SplQueue $cola;

    public function __construct()
    {
        $this->cola = new SplQueue();
    }

    public function agregar(array $pedido): void
    {
        $this->cola->enqueue($pedido);
    }

    public function siguiente(): ?array
    {
        return $this->cola->isEmpty() ? null : $this->cola->dequeue();
    }

    public function cantidad(): int
    {
        return $this->cola->count();
    }
}
