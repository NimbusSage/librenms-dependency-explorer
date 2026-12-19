<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Relationship;

final class RelationshipException extends \RuntimeException
{
    public function __construct(public readonly string $field, string $message)
    {
        parent::__construct($message);
    }
}
