<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        $titles = [
            'Complete Project Documentation',
            'Fix Authentication Bugs',
            'Design Database Schema',
            'Implement User Profile Feature',
            'Write Unit Tests',
            'Review Code Changes',
            'Optimize Database Queries',
            'Setup CI/CD Pipeline',
            'Create API Endpoints',
            'Implement Caching Strategy',
            'Write Integration Tests',
            'Deploy to Production',
            'Setup Monitoring & Logging',
            'Implement Email Notifications',
            'Design UI Components',
            'Refactor Legacy Code',
            'Create Admin Dashboard',
            'Setup Database Backups',
            'Implement Search Feature',
            'Create User Documentation',
            'Setup API Rate Limiting',
            'Implement Two-Factor Authentication',
            'Optimize Frontend Performance',
            'Create Database Indexes',
            'Implement Real-time Updates',
        ];

        $descriptions = [
            'This is a critical feature that needs immediate attention',
            'Complete the implementation and submit for review',
            'Needs thorough testing before deployment',
            'Coordinate with the team for better understanding',
            'Schedule a meeting to discuss requirements',
            'Follow up with client for approval',
            'Ensure all edge cases are covered',
            'Document the changes for future reference',
            'This task depends on completing task #2',
            'High priority - address security concerns',
            'Requires database migration',
            'Need to refactor for better performance',
            'Should be completed before release',
            'Coordinate with UI/UX team',
            'Contains breaking changes - needs discussion',
            'Schedule peer code review',
            'Requires stakeholder approval',
            'Follow company coding standards',
            'Include comprehensive error handling',
            'Add proper logging and monitoring',
            'Requires load testing',
            'Backward compatibility required',
            'Include rollback plan',
            'Needs vendor approval',
            'Schedule training session for team',
        ];

        $statuses = ['pending', 'in_progress', 'done'];
        $priorities = ['low', 'medium', 'high'];

        $assignees = [
            'John Doe',
            'Jane Smith',
            'Mike Johnson',
            'Sarah Williams',
            'David Brown',
            'Emma Davis',
            'Robert Miller',
            'Lisa Anderson',
        ];

        return [
            'title' => $this->faker->randomElement($titles),
            'description' => $this->faker->randomElement($descriptions),
            'status' => $this->faker->randomElement($statuses),
            'priority' => $this->faker->randomElement($priorities),
            'due_date' => $this->faker->dateTimeBetween('now', '+90 days')->format('Y-m-d'),
            'assigned_to' => $this->faker->randomElement($assignees),
        ];
    }
}
