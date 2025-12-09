<?php
use PHPUnit\Framework\TestCase;

// Подключаем автозагрузку Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Подключаем тестируемый класс
require_once __DIR__ . '/../src/Stack.php';

class StackTest extends TestCase
{
    private $stack;

    // Выполняется перед КАЖДЫМ тестом
    protected function setUp(): void
    {
        $this->stack = new Stack();
    }

    // Тест: Добавление элемента в стек
    public function testPush()
    {
        $this->stack->push('item1');
        $this->assertFalse($this->stack->isEmpty());
        $this->assertEquals(1, $this->stack->size());
    }

    // Тест: Удаление элемента из стека
    public function testPop()
    {
        $this->stack->push('item1');
        $this->stack->push('item2');
        
        $poppedItem = $this->stack->pop();
        $this->assertEquals('item2', $poppedItem);
        $this->assertEquals(1, $this->stack->size());
    }

    // Тест: Проверка пустого стека
    public function testIsEmpty()
    {
        $this->assertTrue($this->stack->isEmpty());
        
        $this->stack->push('item');
        $this->assertFalse($this->stack->isEmpty());
    }

    // Тест: Исключение при pop из пустого стека
    public function testPopFromEmptyStack()
    {
        $this->expectException(UnderflowException::class);
        $this->expectExceptionMessage("Cannot pop from an empty stack");
        
        $this->stack->pop();
    }

    // Тест: Несколько операций push/pop
    public function testMultipleOperations()
    {
        // Добавляем 3 элемента
        $this->stack->push('first');
        $this->stack->push('second');
        $this->stack->push('third');
        
        $this->assertEquals(3, $this->stack->size());
        
        // Удаляем и проверяем порядок (LIFO)
        $this->assertEquals('third', $this->stack->pop());
        $this->assertEquals('second', $this->stack->pop());
        $this->assertEquals('first', $this->stack->pop());
        
        $this->assertTrue($this->stack->isEmpty());
    }
}
?>