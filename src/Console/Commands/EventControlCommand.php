<?php

namespace Bbim\Otpify\Console\Commands;

use Bbim\Otpify\Helpers\EventController;
use Illuminate\Console\Command;

class EventControlCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'otpify:events
                            {action : Action to perform (status|enable|disable|preset|reset)}
                            {--event= : Specific event name}
                            {--preset= : Preset name}
                            {--all : Apply to all events}';

    /**
     * The console command description.
     */
    protected $description = 'Control OTP events configuration';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $action = $this->argument('action');

        switch ($action) {
            case 'status':
                return $this->showStatus();
            case 'enable':
                return $this->enableEvents();
            case 'disable':
                return $this->disableEvents();
            case 'preset':
                return $this->setPreset();
            case 'reset':
                return $this->resetConfiguration();
            default:
                $this->error("Invalid action: {$action}");
                $this->showHelp();
                return 1;
        }
    }

    /**
     * Show current events status.
     */
    protected function showStatus(): int
    {
        $config = EventController::getConfiguration();

        $this->info('OTP Events Configuration:');
        $this->line('');

        $this->line("Global Status: " . ($config['global_enabled'] ? '<fg=green>Enabled</>' : '<fg=red>Disabled</>'));
        $this->line("Current Preset: <fg=cyan>{$config['current_preset']}</>");
        $this->line('');

        $this->info('Events Status:');
        $headers = ['Event', 'Status'];
        $rows = [];

        foreach ($config['events_status'] as $event => $enabled) {
            $rows[] = [
                $event,
                $enabled ? '<fg=green>Enabled</>' : '<fg=red>Disabled</>'
            ];
        }

        $this->table($headers, $rows);

        if (!empty($config['individual_overrides'])) {
            $this->line('');
            $this->info('Individual Overrides:');
            foreach ($config['individual_overrides'] as $event => $status) {
                $this->line("  {$event}: " . ($status ? '<fg=green>Enabled</>' : '<fg=red>Disabled</>'));
            }
        }

        $this->line('');
        $this->info('Available Presets: ' . implode(', ', $config['available_presets']));
        $this->info('Available Events: ' . implode(', ', $config['available_events']));

        return 0;
    }

    /**
     * Enable events.
     */
    protected function enableEvents(): int
    {
        if ($this->option('all')) {
            EventController::enableAll();
            $this->info('All events enabled globally.');
            return 0;
        }

        $event = $this->option('event');
        if (!$event) {
            $this->error('Please specify --event or use --all');
            return 1;
        }

        try {
            EventController::enableEvent($event);
            $this->info("Event '{$event}' enabled.");
        } catch (\InvalidArgumentException $e) {
            $this->error($e->getMessage());
            return 1;
        }

        return 0;
    }

    /**
     * Disable events.
     */
    protected function disableEvents(): int
    {
        if ($this->option('all')) {
            EventController::disableAll();
            $this->info('All events disabled globally.');
            return 0;
        }

        $event = $this->option('event');
        if (!$event) {
            $this->error('Please specify --event or use --all');
            return 1;
        }

        try {
            EventController::disableEvent($event);
            $this->info("Event '{$event}' disabled.");
        } catch (\InvalidArgumentException $e) {
            $this->error($e->getMessage());
            return 1;
        }

        return 0;
    }

    /**
     * Set preset.
     */
    protected function setPreset(): int
    {
        $preset = $this->option('preset');
        if (!$preset) {
            $this->error('Please specify --preset');
            return 1;
        }

        try {
            EventController::setPreset($preset);
            $this->info("Preset '{$preset}' applied.");
        } catch (\InvalidArgumentException $e) {
            $this->error($e->getMessage());
            return 1;
        }

        return 0;
    }

    /**
     * Reset configuration.
     */
    protected function resetConfiguration(): int
    {
        EventController::reset();
        $this->info('Events configuration reset to defaults.');
        return 0;
    }

    /**
     * Show help information.
     */
    protected function showHelp(): void
    {
        $this->line('');
        $this->info('Available actions:');
        $this->line('  status  - Show current events status');
        $this->line('  enable  - Enable events (use --event or --all)');
        $this->line('  disable - Disable events (use --event or --all)');
        $this->line('  preset  - Set preset (use --preset)');
        $this->line('  reset   - Reset to default configuration');
        $this->line('');
        $this->info('Examples:');
        $this->line('  php artisan otpify:events status');
        $this->line('  php artisan otpify:events enable --event otp_sent');
        $this->line('  php artisan otpify:events disable --all');
        $this->line('  php artisan otpify:events preset --preset critical_only');
        $this->line('  php artisan otpify:events reset');
    }
}
