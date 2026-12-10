<?php declare(strict_types=1);

namespace VincentBourgonje\UltimateCmsTools\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use VincentBourgonje\UltimateCmsTools\Core\CustomAssetsRestorer;

#[AsCommand(name: 'uct:custom-assets:restore', description: 'Rewrite missing Custom CSS + JS files from the stored configuration.')]
final class CustomAssetsRestoreCommand extends Command
{
    public function __construct(private readonly CustomAssetsRestorer $restorer)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $restored = $this->restorer->restoreAll();
        (new SymfonyStyle($input, $output))->success(sprintf('Restored %d missing Custom CSS + JS file(s).', $restored));

        return self::SUCCESS;
    }
}
