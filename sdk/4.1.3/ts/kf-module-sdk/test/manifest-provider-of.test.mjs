// kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/ManifestProviderOfTest.java. Do not edit by hand.
//
// The capability providerOf of kf-module-conf.json (protocol 2.4, additive, sdk-protocol.md §15.11): the platform domains a module declares it provides, from a closed vocabulary (in 2.4 only threed). Known
// only under schemaVersion 3. The SDK reads the list on the typed manifest and refuses locally the grammar, with the
// texts of §3.2; the class internal and one live provider per domain are the platform's.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { Manifest, ManifestCheck } from '../dist/index.js';

function manifest(schemaVersion, providerOf) {
  return `{"schemaVersion":${schemaVersion},"slug":"kf-three","version":"1.0.0","platform":">=4.1","name":"module.name",
 "i18n":{"en":{"module.name":"Three"}},
 "capabilities":{${providerOf == null ? '' : `"providerOf":${providerOf}`}}}`;
}

function refused(schemaVersion, providerOf, expected) {
  const errors = ManifestCheck.validate(manifest(schemaVersion, providerOf)).errors;
  assert.ok(errors.length > 0, String(providerOf));
  assert.ok(errors.some((e) => e.includes(expected)), `${expected} not in ${JSON.stringify(errors)}`);
}

test('providerOf ["threed"] is valid and read on the typed manifest', () => {
  const json = manifest(3, '["threed"]');
  const result = ManifestCheck.validate(json);
  assert.ok(result.ok(), JSON.stringify(result.errors));
  assert.deepEqual([...Manifest.parse(json).capabilities.providerOf], [Manifest.DOMAIN_THREED]);
});

test('absent or empty providerOf is valid and reads as an empty list', () => {
  for (const value of [null, '[]']) {
    const json = manifest(3, value);
    assert.ok(ManifestCheck.validate(json).ok(), String(value));
    assert.deepEqual([...Manifest.parse(json).capabilities.providerOf], []);
  }
});

test('a domain outside the vocabulary is refused, naming the known domains', () => {
  refused(3, '["foo"]', 'capabilities.providerOf[0] "foo" is not a platform domain (known: threed)');
  refused(3, '[1]', 'capabilities.providerOf[0] 1 is not a platform domain (known: threed)');
});

test('a domain declared twice is refused at its second place', () => {
  refused(3, '["threed","threed"]', 'capabilities.providerOf[1] "threed" is declared twice');
});

test('a text instead of a list is refused as not an array', () => {
  refused(3, '"threed"', 'capabilities.providerOf must be an array');
});

test('providerOf under schemaVersion 2 is refused with the schema guard', () => {
  refused(2, '["threed"]', 'capabilities.providerOf requires "schemaVersion": 3 (this manifest is schemaVersion 2)');
});

test('the vocabulary of protocol 2.4 is exactly threed', () => {
  assert.deepEqual([...Manifest.PROVIDER_DOMAINS], ['threed']);
  assert.ok(Manifest.CAPABILITY_KEYS.includes('providerOf'));
});
