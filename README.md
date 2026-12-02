# 3GM GLPI Plugins

A collection of open-source plugins for **GLPI 12**, developed and maintained by **3GM**. Each subdirectory in this repository contains a standalone plugin.

## Available Plugins

| Plugin | Directory | Version | GLPI Compatibility | Description |
| :--- | :--- | :--- | :--- | :--- |
| **x-tactical** | [`xtactical/`](xtactical/) | 1.1 | 12.x | Adds a customizable button on the Computer form that links directly to Tactical RMM using the machine's `tacticalrmm` Remote Management ID. |

## General Installation

Because this repository holds multiple plugins, copy only the specific plugin folder(s) you need into your GLPI `plugins/` directory—do not copy the entire repository root.

1. **Download or clone this repository.**
2. **Copy the desired plugin folder** (for example, `xtactical/`) into your GLPI installation's `plugins/` directory:
   ```text
   <glpi_root>/plugins/xtactical/