<?php

class Stack
{
    private $items = [];

    // Добавить элемент в стек
    public function push($item)
    {
        array_push($this->items, $item);
    }

    // Удалить и вернуть верхний элемент
    public function pop()
    {
        if ($this->isEmpty()) {
            throw new UnderflowException("Cannot pop from an empty stack");
        }
        return array_pop($this->items);
    }

    // Проверить, пуст ли стек
    public function isEmpty()
    {
        return empty($this->items);
    }

    // Вернуть размер стека (для тестов)
    public function size()
    {
        return count($this->items);
    }
}
?>