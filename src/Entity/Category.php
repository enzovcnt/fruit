<?php

namespace App\Entity;

use App\Repository\CategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;


#[ORM\Entity(repositoryClass: CategoryRepository::class)]
class Category
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['read', 'premium'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['read', 'premium'])]
    private ?string $name = null;

    /**
     * @var Collection<int, Vegetable>
     */
    #[ORM\OneToMany(targetEntity: Vegetable::class, mappedBy: 'category')]
    private Collection $vegetable;

    /**
     * @var Collection<int, Fruit>
     */
    #[ORM\OneToMany(targetEntity: Fruit::class, mappedBy: 'category')]
    private Collection $fruit;

    public function __construct()
    {
        $this->vegetable = new ArrayCollection();
        $this->fruit = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return Collection<int, Vegetable>
     */
    public function getVegetable(): Collection
    {
        return $this->vegetable;
    }

    public function addVegetable(Vegetable $vegetable): static
    {
        if (!$this->vegetable->contains($vegetable)) {
            $this->vegetable->add($vegetable);
            $vegetable->setCategory($this);
        }

        return $this;
    }

    public function removeVegetable(Vegetable $vegetable): static
    {
        if ($this->vegetable->removeElement($vegetable)) {
            // set the owning side to null (unless already changed)
            if ($vegetable->getCategory() === $this) {
                $vegetable->setCategory(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Fruit>
     */
    public function getFruit(): Collection
    {
        return $this->fruit;
    }

    public function addFruit(Fruit $fruit): static
    {
        if (!$this->fruit->contains($fruit)) {
            $this->fruit->add($fruit);
            $fruit->setCategory($this);
        }

        return $this;
    }

    public function removeFruit(Fruit $fruit): static
    {
        if ($this->fruit->removeElement($fruit)) {
            // set the owning side to null (unless already changed)
            if ($fruit->getCategory() === $this) {
                $fruit->setCategory(null);
            }
        }

        return $this;
    }
}
