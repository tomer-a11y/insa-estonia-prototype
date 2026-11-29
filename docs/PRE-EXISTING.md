# Pre-existing components

Annex 7, section 5.4 asks the tenderer to separate components that existed before this task from what was made for it. Spec section 7 asks for each such file to be listed here and marked with the header comment `Pre-existing FatFish component, not created for this task.`

**No pre-existing FatFish components are used.** All of the following were created for this task, during build steps 1–15:

- the DDEV configuration and the `insa-install` command
- the CI workflow
- the custom modules `insa_core` and `insa_review`
- the theme `insa`, with its components
- the configuration in `config/sync`
- the site recipe and its sample content
- the tests
- the documentation

The third-party software they build on (Drupal core, contributed modules, Composer libraries, the TEDI tokens, fonts and icons) is listed with its licences in `docs/LICENCES.md`. It is not FatFish's.

If FatFish components are added later, list each file or directory here and add the header comment to it.
