<?php

declare(strict_types=1);

namespace BumbalIntegration\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('bumbal_integration');

        $rootNode = $treeBuilder->getRootNode();
        $rootNode
            ->children()
                ->scalarNode('api_base_url')->defaultValue('')->end()
                ->scalarNode('api_key')->defaultValue('')->end()
            ->end();

        return $treeBuilder;
    }
}

