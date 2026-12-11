<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use App\Enum\Role;
use App\Repository\UserRepository;
use App\State\UserPasswordHasher;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ApiResource(
    operations: [
        new GetCollection(),
        new Post(
            validationContext: [
                'groups' => ['Default', 'user:create'],
            ],
            processor: UserPasswordHasher::class
        ),
        new Get(),
        new Put(processor: UserPasswordHasher::class),
        new Patch(processor: UserPasswordHasher::class),
        new Delete(),
    ],
    normalizationContext: [
        'groups' => ['user:read'],
    ],
    denormalizationContext: [
        'groups' => ['user:create', 'user:update'],
    ],
)]
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: 'users')]
#[ORM\UniqueConstraint(name: 'UNIQ_USERS_EMAIL', fields: ['email'])]
#[UniqueEntity('email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[Assert\NotBlank(groups: ['user:create'])]
    #[Groups(['user:create', 'user:update'])]
    private ?string $plainPassword = null;

    /**
     * @var list<string>
     */
    #[Groups(['user:read', 'user:create', 'user:update'])]
    #[Assert\All([
        new Assert\Choice(choices: ['ROLE_EMPLOYEE', 'ROLE_MANAGER', 'ROLE_HR', 'ROLE_ADMIN']),
    ])]
    #[Assert\NotBlank(groups: ['user:create'])]
    #[ORM\Column(type: Types::JSON)]
    private array $roles = [];

    #[ORM\Column]
    private bool $isActive = true;

    #[Groups(['user:read', 'user:create', 'user:update'])]
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $manager = null;

    public function __construct(
        #[Groups(['user:read', 'user:create', 'user:update', 'user:profil'])]
        #[ORM\Column(length: 180)]
        private string $email,
        #[Groups(['user:read', 'user:create', 'user:update', 'user:profil'])]
        #[ORM\Column(length: 50)]
        private string $firstname,
        #[Groups(['user:read', 'user:create', 'user:update', 'user:profil'])]
        #[ORM\Column(length: 50)]
        private string $lastname
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_values(array_unique($roles));
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): void
    {
        $this->roles = $roles;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getPlainPassword(): ?string
    {
        return $this->plainPassword;
    }

    public function setPlainPassword(?string $plainPassword): self
    {
        $this->plainPassword = $plainPassword;

        return $this;
    }

    public function getFirstname(): string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): void
    {
        $this->firstname = $firstname;
    }

    public function getLastname(): string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): void
    {
        $this->lastname = $lastname;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): void
    {
        $this->isActive = $isActive;
    }

    public function getManager(): ?self
    {
        return $this->manager;
    }

    public function setManager(?self $manager): void
    {
        $this->manager = $manager;
    }

    /**
     * Valide le choix du manager.
     *
     * #[Assert\Callback] : le Validator de Symfony appelle cette méthode tout seul
     * au moment de la validation (POST, PUT, PATCH). Si on ajoute une violation,
     * l'API répond en 422 avec le message d'erreur.
     */
    #[Assert\Callback]
    public function validateManager(ExecutionContextInterface $context): void
    {
        // Cas 1 : aucun manager choisi. Le champ est facultatif, donc rien à vérifier.
        if (! $this->manager instanceof self) {
            return;
        }

        // Cas 2 : un utilisateur ne peut pas être son propre manager.
        if ($this->manager === $this) {
            $context->buildViolation('Un utilisateur ne peut pas être son propre manager.')
                ->atPath('manager') // l'erreur apparaît sur le champ "manager" dans la réponse
                ->addViolation();

            return; // inutile de faire la vérification suivante
        }

        // Cas 3 : le manager choisi doit avoir le rôle ROLE_MANAGER.
        // "true" = comparaison stricte dans in_array().
        if (! in_array(Role::MANAGER->value, $this->manager->getRoles(), true)) {
            $context->buildViolation('Le manager choisi doit avoir le rôle ROLE_MANAGER.')
                ->atPath('manager')
                ->addViolation();
        }
    }
}
