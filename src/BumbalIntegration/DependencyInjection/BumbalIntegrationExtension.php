<?php

declare(strict_types=1);

namespace BumbalIntegration\DependencyInjection;

use BumbalIntegration\Domain\Port\BumbalClientInterface;
use BumbalIntegration\Infrastructure\Bumbal\BumbalApiClient;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\XmlFileLoader;

class BumbalIntegrationExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $loader = new XmlFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config'));
        $loader->load('services.xml');

        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        // Configure Bumbal API client
        $bumbalClientDefinition = $container->getDefinition(BumbalApiClient::class);
        $bumbalClientDefinition->setArguments([
            $config['api_base_url'] ?? '',
            $config['api_key'] ?? '',
        ]);

        // Register BumbalClientInterface alias
        $container->setAlias(BumbalClientInterface::class, BumbalApiClient::class);
    }

    public function getAlias(): string
    {
        return 'bumbal_integration';
    }
}

