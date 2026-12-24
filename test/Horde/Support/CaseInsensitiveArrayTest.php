<?php
/**
 * Copyright 2013-2017 Horde LLC (http://www.horde.org/)
 *
 * @category   Horde
 * @internal
 * @license    http://www.horde.org/licenses/bsd
 * @package    Support
 * @subpackage UnitTests
 */

/**
 * @category   Horde
 * @internal
 * @license    http://www.horde.org/licenses/bsd
 * @package    Support
 * @subpackage UnitTests
 */
class Horde_Support_CaseInsensitiveArrayTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @dataProvider implementsProvider
     */
    public function testImplements($interface)
    {
        $o = new Horde_Support_CaseInsensitiveArray();
        $this->assertInstanceOf($interface, $o);
    }

    public function implementsProvider()
    {
        return array(
            array('ArrayAccess'),
            array('Traversable'),
            array('Countable')
        );
    }

    public function testOffsetGetReturnsValueAtOffset()
    {
        $o = new Horde_Support_CaseInsensitiveArray(array('foo' => 'bar'));
        $this->assertEquals('bar', $o['foo']);
    }

    public function testOffsetGetReturnsNullWhenOffsetDoesNotExist()
    {
        $o = new Horde_Support_CaseInsensitiveArray();
        $this->assertNull($o['foo']);
    }

    public function testCaseInsensitiveKeys()
    {
        $o = new Horde_Support_CaseInsensitiveArray(array('foo' => 'bar'));

        $this->assertTrue(isset($o['foo']));
        $this->assertTrue(isset($o['Foo']));
        $this->assertTrue(isset($o['FOO']));

        $this->assertEquals(
            'bar',
            $o['foo']
        );
        $this->assertEquals(
            'bar',
            $o['Foo']
        );
        $this->assertEquals(
            'bar',
            $o['FOO']
        );

        unset($o['FOO']);

        $this->assertFalse(isset($o['foo']));
    }

    public function testSetWithOtherCaseReplacesValue()
    {
        $o = new Horde_Support_CaseInsensitiveArray(array('Foo' => 'bar'));
        $o['FOO'] = 'baz';
        $o['Qux'] = 1;
        $o['qux'] = 2;

        $this->assertSame(array('Foo' => 'baz', 'Qux' => 2), $o->getArrayCopy());
    }

    public function testSetAfterUnset()
    {
        $o = new Horde_Support_CaseInsensitiveArray(array('Foo' => 'bar'));
        unset($o['foo']);
        $o['FOO'] = 'baz';

        $this->assertSame(array('FOO' => 'baz'), $o->getArrayCopy());
        $this->assertSame('baz', $o['Foo']);
    }

    public function testCloneIsIndependent()
    {
        $o = new Horde_Support_CaseInsensitiveArray(array('Foo' => 'bar'));
        $clone = clone $o;
        $clone['foo'] = 'baz';
        $clone['Qux'] = 1;
        unset($o['Foo']);

        $this->assertSame(array(), $o->getArrayCopy());
        $this->assertNull($o['qux']);
        $this->assertSame(array('Foo' => 'baz', 'Qux' => 1), $clone->getArrayCopy());
        $this->assertSame('baz', $clone['FOO']);
    }

    public function testFirstOfSimilarKeysIsUsed()
    {
        $o = new Horde_Support_CaseInsensitiveArray(array('Foo' => 1, 'FOO' => 2));

        $this->assertSame(1, $o['foo']);
        $this->assertSame(2, $o['FOO']);
    }

    public function testLookupAfterUnserialize()
    {
        $o = unserialize(serialize(new Horde_Support_CaseInsensitiveArray(array('Foo' => 'bar'))));

        $this->assertSame('bar', $o['FOO']);
    }
}
