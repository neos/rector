<?php

declare (strict_types=1);

namespace Neos\Rector\Generic\Rules;

use Neos\Rector\Utility\CodeSampleLoader;
use PhpParser\Node;
use PhpParser\Node\Stmt\TraitUse;
use PhpParser\NodeVisitor;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\Contract\DocumentedRuleInterface;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use Webmozart\Assert\Assert;

/**
 * Re-implementation of the former core rule \Rector\Removing\Rector\Class_\RemoveTraitUseRector,
 * which was removed from rector/rector.
 */
final class RemoveTraitUseRector extends AbstractRector implements ConfigurableRectorInterface, DocumentedRuleInterface
{
    /**
     * @var string[]
     */
    private array $traitsToRemove = [];

    public function getRuleDefinition(): RuleDefinition
    {
        return CodeSampleLoader::fromFile('Remove specific traits from code', __CLASS__, [
            'Foo\Bar\SomeTrait'
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [TraitUse::class];
    }

    /**
     * Operates on the TraitUse statement only (instead of the whole class), so that the type information of the
     * surrounding class stays intact for subsequent rules (e.g. return types of removed trait methods).
     *
     * @param TraitUse $node
     */
    public function refactor(Node $node): TraitUse|int|null
    {
        $remainingTraits = [];
        foreach ($node->traits as $trait) {
            if (!$this->isNames($trait, $this->traitsToRemove)) {
                $remainingTraits[] = $trait;
            }
        }

        if (count($remainingTraits) === count($node->traits)) {
            return null;
        }
        if ($remainingTraits === []) {
            return NodeVisitor::REMOVE_NODE;
        }
        $node->traits = $remainingTraits;
        return $node;
    }

    /**
     * @param mixed[] $configuration
     */
    public function configure(array $configuration): void
    {
        Assert::allString($configuration);
        $this->traitsToRemove = $configuration;
    }
}
