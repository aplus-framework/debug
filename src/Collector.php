<?php declare(strict_types=1);
/*
 * This file is part of Aplus Framework Debug Library.
 *
 * (c) Natan Felles <natanfelles@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace Aplus\Debug;

use RuntimeException;

/**
 * Class Collector.
 *
 * @package debug
 */
abstract class Collector
{
    protected string $name;
    /**
     * @var array<mixed>
     */
    protected array $data = [];
    /**
     * @var array<int,Activity>
     */
    protected array $activities = [];

    public function __construct(string $name = 'default')
    {
        $this->name = $name;
    }

    public function getName() : string
    {
        return $this->name;
    }

    public function getSafeName() : string
    {
        return Debugger::makeSafeName($this->getName());
    }

    /**
     * @param array<mixed> $data
     *
     * @return static
     */
    public function addData(array $data) : static
    {
        $this->data[] = $data;
        return $this;
    }

    /**
     * @return array<mixed>
     */
    public function getData() : array
    {
        return $this->data;
    }

    public function hasData() : bool
    {
        return !empty($this->data);
    }

    /**
     * Turn on output buffering.
     *
     * @param callable|null $callback
     * @param int $chunkSize
     * @param int $flags
     */
    protected function obStart(?callable $callback = null, int $chunkSize = 0, int $flags = \PHP_OUTPUT_HANDLER_STDFLAGS) : void
    {
        $started = \ob_start($callback, $chunkSize, $flags);
        if ($started === false) {
            throw new RuntimeException('Unable to turn on output buffering');
        }
    }

    /**
     * Get current buffer contents and delete current output buffer.
     *
     * @return string
     */
    protected function obGetClean() : string
    {
        $contents = \ob_get_clean();
        if ($contents === false) {
            throw new RuntimeException('Unable to get current buffer contents and delete current output buffer');
        }
        return $contents;
    }

    /**
     * @return array<int,Activity>
     */
    public function getActivities() : array
    {
        return $this->activities;
    }

    abstract public function getContents() : string;
}
