<?php

namespace App;

use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\DiscriminatorColumn;
use Doctrine\ORM\Mapping\DiscriminatorMap;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Index;
use Doctrine\ORM\Mapping\InheritanceType;
use Doctrine\ORM\Mapping\ManyToOne;
use Doctrine\ORM\Mapping\OneToMany;
use Doctrine\ORM\Mapping\Table;

#[Entity, Table(name: 'directory')]
#[Index(columns: ['dir_key'])]
#[InheritanceType('SINGLE_TABLE')]
#[DiscriminatorColumn(name: 'type', type: 'string')]
#[DiscriminatorMap(['main' => Directory::class])]
abstract class AbstractDirectory
{
    #[Id, GeneratedValue]
    #[Column(name: 'id', type: 'integer')]
    private int $id;

    #[Column(name: 'dir_key', type: 'string')]
    private string $dirKey;

    #[Column(name: 'deleted_at', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $deletedAt = null;

    #[ManyToOne(targetEntity: Directory::class, fetch: 'LAZY', inversedBy: 'directories')]
    private ?Directory $parent = null;

    #[OneToMany(mappedBy: 'parent', targetEntity: Directory::class, fetch: 'EXTRA_LAZY', indexBy: 'dirKey')]
    private Collection $children;

    public function getId(): int
    {
        return $this->id;
    }

    public function getDirKey(): string
    {
        return $this->dirKey;
    }

    public function setDirKey(string $dirKey): Directory
    {
        $this->dirKey = $dirKey;
        return $this;
    }

    public function getDeletedAt(): ?\DateTimeImmutable
    {
        return $this->deletedAt;
    }

    public function setDeletedAt(?\DateTimeImmutable $deletedAt): Directory
    {
        $this->deletedAt = $deletedAt;
        return $this;
    }

    public function getParent(): ?Directory
    {
        return $this->parent;
    }

    public function setParent(?Directory $parent): Directory
    {
        $this->parent = $parent;
        return $this;
    }

    public function getChildren(): Collection
    {
        return $this->children;
    }

    public function setChildren(Collection $children): Directory
    {
        $this->children = $children;
        return $this;
    }
}
