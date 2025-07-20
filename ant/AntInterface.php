<?php

declare(strict_types=1);

namespace ant;

interface AntInterface
{
    public function execute($params);
    public function parse();
}
