# Multi-Business Monitoring Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Convert ShiftLedger into a business-scoped monitoring system with authorized business switching and consolidated owner visibility.

**Architecture:** Add businesses and user-business memberships, store the selected business in the session, and enforce ownership through a reusable business scope applied to operational models and controller writes. Preserve a separate all-business summary path for authorized multi-business admins.

**Tech Stack:** Laravel 12, PHP 8.2+, MySQL, Blade.

**Spec:** `docs/superpowers/specs/2026-10-29-multi-business-monitoring-design.md`

## Tasks

1. Add businesses, memberships, and a default-business migration for existing records; add models and seed data.
2. Add authenticated business context middleware, switch route, and sidebar selector.
3. Add business scoping and business IDs to employee, attendance, sales, expenses, cash, payroll, supplies, inventory, and audit writes/queries.
4. Add owner all-business monitoring summary and business-aware dashboard labels.
5. Add feature tests for isolation, switching, unauthorized access, and consolidated totals; run migrations and verification.
