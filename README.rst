====================================
TYPO3 Extension ``voucher``
====================================

.. image:: https://img.shields.io/badge/TYPO3-13.4%20%7C%2014-orange.svg
   :target: https://typo3.org
   :alt: TYPO3 Compatibility

.. image:: https://img.shields.io/badge/Version-1.0.0-brightgreen.svg
   :target: https://github.com/franzholz/voucher
   :alt: Version 1.0.0

.. image:: https://img.shields.io/badge/License-GPL--2.0--or--later-blue.svg
   :target: https://gnu.org
   :alt: License

Extension to manage voucher codes for frontend users (``fe_users``) via the TYPO3 List module. It integrates with shop and registration workflows such as `tt_products <https://ttproducts.de>`__ and ``agency``.

*This extension was originally brought to you by pimp-my-pad.de.*

:Repository:  https://github.com/franzholz/voucher
:TER:         https://extensions.typo3.org/extension/voucher
:Homepage:    https://jambage.com

----

Features
========

* **Voucher Code Management:** Create, edit, and manage voucher records (``tx_voucher_codes``) directly in the TYPO3 backend List module.
* **Frontend User Assignment:** Link voucher codes to specific frontend users (``fe_users``) and user groups.
* **Shop & Registration Integration:** Works together with ``tt_products`` and ``agency``.

Requirements
============

* **TYPO3 CMS:** ``^13.4 || ^14`` (13 LTS, 14 LTS)
* **PHP:** ``^8.2``
* **Required Extensions:** ``jambagecom/div2007`` (``^2.0``)
* **Suggested Extensions:** ``jambagecom/tt-products`` (``>=2.16.0,<4``) or ``jambagecom/agency`` (``>=1.0.3,<2``)

Installation
============

Installation via Composer (recommended)
---------------------------------------

Run the following command in your TYPO3 project root:

.. code-block:: bash

   composer require jambagecom/voucher

Installation via Extension Manager
----------------------------------

1. Go to **Admin Tools > Extensions** in the TYPO3 backend.
2. Switch to **Get Extensions** and search for ``voucher``.
3. Click **Import and Install** (or upload the ZIP/T3X file from the TER).
4. Activate the extension in the **Installed Extensions** list.

Configuration
=============

Integration with ``tt_products``
--------------------------------

If you want to use the ``voucher`` extension together with ``tt_products``, add the following TypoScript configuration to your ``tt_products`` setup:

.. code-block:: typoscript

   plugin.tt_products {
       table.voucher = tx_voucher_codes
       voucher.active = 1
   }

Support & Contributing
======================

* **Issues & Bug Reports:** Please report issues in the official `GitHub Issue Tracker <https://github.com/franzholz/voucher/issues>`__ (e.g., Issue `#1 <https://github.com/franzholz/voucher/issues/1>`__ regarding the backend module can now be closed with v1.0.0).
* **Pull Requests:** Contributions are welcome. Please fork the repository and submit a pull request.

License
=======

This project is licensed under the `GNU General Public License v2.0 or later (GPL-2.0-or-later) <https://www.gnu.org/licenses/old-licenses/gpl-2.0.en.html>`__.
