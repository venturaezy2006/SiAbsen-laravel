<?php

namespace App\Console\Commands;

use Illuminate\Database\ConnectionResolverInterface;
use Illuminate\Database\Console\ShowCommand;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Collection;
use Throwable;

class SafeDbShowCommand extends ShowCommand
{
    /**
     * Execute the console command.
     *
     * @param  \Illuminate\Database\ConnectionResolverInterface  $connections
     * @return int
     */
    public function handle(ConnectionResolverInterface $connections)
    {
        $connection = $connections->connection($database = $this->input->getOption('database'));
        $schema = $connection->getSchemaBuilder();

        $openConnections = null;

        try {
            $openConnections = $connection->threadCount();
        } catch (Throwable) {
            // MariaDB / XAMPP environments can miss performance_schema.session_status.
        }

        $data = [
            'platform' => [
                'config' => $this->getConfigFromDatabase($database),
                'name' => $connection->getDriverTitle(),
                'connection' => $connection->getName(),
                'version' => $connection->getServerVersion(),
                'open_connections' => $openConnections,
            ],
            'tables' => $this->tables($connection, $schema),
        ];

        if ($this->option('views')) {
            $data['views'] = $this->views($connection, $schema);
        }

        if ($this->option('types')) {
            $data['types'] = $this->types($connection, $schema);
        }

        $this->display($data);

        return 0;
    }

    /**
     * Render the database information formatted for the CLI.
     *
     * This avoids Number::format() and Number::fileSize(), which require ext-intl.
     *
     * @param  array  $data
     * @return void
     */
    protected function displayForCli(array $data)
    {
        $platform = $data['platform'];
        $tables = $data['tables'];
        $views = $data['views'] ?? null;
        $types = $data['types'] ?? null;

        $this->newLine();

        $this->components->twoColumnDetail('<fg=green;options=bold>'.$platform['name'].'</>', $platform['version']);
        $this->components->twoColumnDetail('Connection', $platform['connection']);
        $this->components->twoColumnDetail('Database', data_get($platform['config'], 'database'));
        $this->components->twoColumnDetail('Host', data_get($platform['config'], 'host'));
        $this->components->twoColumnDetail('Port', data_get($platform['config'], 'port'));
        $this->components->twoColumnDetail('Username', data_get($platform['config'], 'username'));
        $this->components->twoColumnDetail('URL', data_get($platform['config'], 'url'));
        $this->components->twoColumnDetail('Open Connections', $platform['open_connections'] ?? 'n/a');
        $this->components->twoColumnDetail('Tables', $tables->count());

        if ($tableSizeSum = $tables->sum('size')) {
            $this->components->twoColumnDetail('Total Size', $this->formatBytes($tableSizeSum));
        }

        $this->newLine();

        if ($tables->isNotEmpty()) {
            $hasSchema = ! is_null($tables->first()['schema']);

            $this->components->twoColumnDetail(
                ($hasSchema ? '<fg=green;options=bold>Schema</> <fg=gray;options=bold>/</> ' : '').'<fg=green;options=bold>Table</>',
                'Size'.($this->option('counts') ? ' <fg=gray;options=bold>/</> <fg=yellow;options=bold>Rows</>' : '')
            );

            $tables->each(function ($table) {
                $tableSize = is_null($table['size']) ? null : $this->formatBytes($table['size']);
                $rows = is_null($table['rows']) ? null : number_format($table['rows'], 0, '.', ',');

                $this->components->twoColumnDetail(
                    ($table['schema'] ? $table['schema'].' <fg=gray;options=bold>/</> ' : '').$table['table'].($this->output->isVerbose() ? ' <fg=gray>'.$table['engine'].'</>' : null),
                    ($tableSize ?? '—').($this->option('counts') ? ' <fg=gray;options=bold>/</> <fg=yellow;options=bold>'.($rows ?? '—').'</>' : '')
                );

                if ($this->output->isVerbose() && $table['comment']) {
                    $this->components->bulletList([$table['comment']]);
                }
            });

            $this->newLine();
        }

        if ($views && $views->isNotEmpty()) {
            $hasSchema = ! is_null($views->first()['schema']);

            $this->components->twoColumnDetail(
                ($hasSchema ? '<fg=green;options=bold>Schema</> <fg=gray;options=bold>/</> ' : '').'<fg=green;options=bold>View</>',
                '<fg=green;options=bold>Rows</>'
            );

            $views->each(fn ($view) => $this->components->twoColumnDetail(
                ($view['schema'] ? $view['schema'].' <fg=gray;options=bold>/</> ' : '').$view['view'],
                number_format($view['rows'], 0, '.', ',')
            ));

            $this->newLine();
        }

        if ($types && $types->isNotEmpty()) {
            $this->components->twoColumnDetail('<fg=green;options=bold>Type</>', 'Category');

            $types->each(fn ($type) => $this->components->twoColumnDetail(
                ($type['schema'] ? $type['schema'].' <fg=gray;options=bold>/</> ' : '').$type['name'],
                $type['category']
            ));

            $this->newLine();
        }
    }

    /**
     * Format a byte count without relying on ext-intl.
     *
     * @param  int|float  $bytes
     * @return string
     */
    protected function formatBytes(int|float $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        $size = (float) $bytes;
        $unit = 0;

        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return rtrim(rtrim(number_format($size, 2, '.', ','), '0'), '.').' '.$units[$unit];
    }
}
