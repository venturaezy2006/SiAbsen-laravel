<?php

namespace App\Console\Commands;

use Illuminate\Support\Collection;
use Illuminate\Support\Stringable;
use Illuminate\Foundation\Console\RouteListCommand;
use Illuminate\Routing\ViewController;
use Illuminate\Contracts\Routing\UrlGenerator;
use Symfony\Component\Console\Input\InputOption;

class LegacyRouteListCommand extends RouteListCommand
{
    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return array_merge(parent::getOptions(), [
            ['columns', null, InputOption::VALUE_OPTIONAL, 'Legacy compatibility alias for older route:list usage'],
        ]);
    }

    /**
     * Get the column names to show (lowercase table headers).
     *
     * @return array
     */
    protected function getColumns()
    {
        $columns = $this->option('columns');

        if (blank($columns)) {
            return parent::getColumns();
        }

        return $this->parseColumns(explode(',', $columns));
    }

    /**
     * Get the formatted action for display on the CLI.
     *
     * This keeps route:list working even when legacy column filters hide action.
     *
     * @param  array  $route
     * @return string|null
     */
    protected function formatActionForCli($route)
    {
        $action = $route['action'] ?? null;
        $name = $route['name'] ?? null;

        if (blank($action)) {
            return $name;
        }

        if ($action === 'Closure' || $action === ViewController::class) {
            $path = $route['path'] ?? null;

            if ($name && $path) {
                return $name.'   '.$path;
            }

            return $name ?? $path;
        }

        $name = $name ? "$name   " : null;

        $rootControllerNamespace = $this->laravel[UrlGenerator::class]->getRootControllerNamespace()
            ?? ($this->laravel->getNamespace().'Http\\Controllers');

        if (str_starts_with($action, $rootControllerNamespace)) {
            return $name.substr($action, mb_strlen($rootControllerNamespace) + 1);
        }

        $actionClass = explode('@', $action)[0];

        if (class_exists($actionClass) && str_starts_with((new \ReflectionClass($actionClass))->getFilename(), base_path('vendor'))) {
            $actionCollection = collect(explode('\\', $action));

            return $name.$actionCollection->take(2)->implode('\\').'   '.$actionCollection->last();
        }

        return $name.$action;
    }

    /**
     * Convert the given routes to regular CLI output.
     *
     * This tolerates legacy column filtering that removes route keys used by
     * the default formatter.
     *
     * @param  \Illuminate\Support\Collection  $routes
     * @return array
     */
    protected function forCli($routes)
    {
        $routes = $routes->map(
            fn ($route) => array_merge($route, [
                'action' => $this->formatActionForCli($route),
                'method' => ($route['method'] ?? '') == 'GET|HEAD|POST|PUT|PATCH|DELETE|OPTIONS' ? 'ANY' : ($route['method'] ?? ''),
                'uri' => ! empty($route['domain'] ?? null)
                    ? ($route['domain'].'/'.ltrim($route['uri'] ?? '', '/'))
                    : ($route['uri'] ?? ''),
            ]),
        );

        $maxMethod = mb_strlen($routes->max('method') ?? '');
        $terminalWidth = $this->getTerminalWidth();
        $routeCount = $this->determineRouteCountOutput($routes, $terminalWidth);

        return $routes->map(function ($route) use ($maxMethod, $terminalWidth) {
            [
                'action' => $action,
                'domain' => $domain,
                'method' => $method,
                'middleware' => $middleware,
                'uri' => $uri,
            ] = array_merge([
                'action' => null,
                'domain' => null,
                'method' => '',
                'middleware' => '',
                'uri' => '',
            ], $route);

            $middleware = (new Stringable($middleware))->explode("\n")->filter()->whenNotEmpty(
                fn ($collection) => $collection->map(
                    fn ($middleware) => sprintf('         %sâ‡‚ %s', str_repeat(' ', $maxMethod), $middleware)
                )
            )->implode("\n");

            $spaces = str_repeat(' ', max($maxMethod + 6 - mb_strlen($method), 0));

            $dots = str_repeat('.', max(
                $terminalWidth - mb_strlen($method.$spaces.$uri.$action) - 6 - ($action ? 1 : 0), 0
            ));

            $dots = empty($dots) ? $dots : " $dots";

            if ($action && ! $this->output->isVerbose() && mb_strlen($method.$spaces.$uri.$action.$dots) > ($terminalWidth - 6)) {
                $action = substr($action, 0, $terminalWidth - 7 - mb_strlen($method.$spaces.$uri.$dots)).'â€¦';
            }

            $method = (new Stringable($method))->explode('|')->map(
                fn ($method) => sprintf('<fg=%s>%s</>', $this->verbColors[$method] ?? 'default', $method),
            )->implode('<fg=#6C7280>|</>');

            return [sprintf(
                '  <fg=white;options=bold>%s</> %s<fg=white>%s</><fg=#6C7280>%s %s</>',
                $method,
                $spaces,
                preg_replace('#({[^}]+})#', '<fg=yellow>$1</>', $uri),
                $dots,
                str_replace('   ', ' â€º ', $action ?? ''),
            ), $this->output->isVerbose() && ! empty($middleware) ? "<fg=#6C7280>$middleware</>" : null];
        })
            ->flatten()
            ->filter()
            ->prepend('')
            ->push('')->push($routeCount)->push('')
            ->toArray();
    }
}
