package ro.kf.sdk;

import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;

import java.util.List;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertFalse;
import static org.junit.jupiter.api.Assertions.assertTrue;

/**
 * The capability {@code providerOf} of {@code kf-module-conf.json} (protocol 2.4, additive, sdk-protocol.md §15.11): the platform domains a module declares it provides, from a closed vocabulary (in 2.4 only
 * {@code threed}). Known only under {@code schemaVersion} 3. The SDK reads the list on the typed manifest and refuses
 * locally the grammar, with the texts of §3.2; the class {@code internal} and one live provider per domain are the
 * platform's.
 */
class ManifestProviderOfTest {

    static String manifest(int schemaVersion, String providerOf) {
        return """
                {"schemaVersion":%d,"slug":"kf-three","version":"1.0.0","platform":">=4.1","name":"module.name",
                 "i18n":{"en":{"module.name":"Three"}},
                 "capabilities":{%s}}
                """.formatted(schemaVersion, providerOf == null ? "" : "\"providerOf\":" + providerOf);
    }

    static void refused(int schemaVersion, String providerOf, String expected) {
        List<String> errors = ManifestCheck.validate(manifest(schemaVersion, providerOf)).errors();
        assertFalse(errors.isEmpty(), providerOf);
        assertTrue(errors.stream().anyMatch(e -> e.contains(expected)), expected + " not in " + errors);
    }

    @Test
    @DisplayName("providerOf [\"threed\"] is valid and read on the typed manifest")
    void threedIsValidAndRead() {
        String json = manifest(3, "[\"threed\"]");
        ManifestCheck.Result result = ManifestCheck.validate(json);
        assertTrue(result.ok(), result.errors().toString());
        assertEquals(List.of(Manifest.DOMAIN_THREED), Manifest.parse(json).capabilities().providerOf());
    }

    @Test
    @DisplayName("absent or empty providerOf is valid and reads as an empty list")
    void absentOrEmptyIsValid() {
        for (String value : new String[] {null, "[]"}) {
            String json = manifest(3, value);
            assertTrue(ManifestCheck.validate(json).ok(), String.valueOf(value));
            assertEquals(List.of(), Manifest.parse(json).capabilities().providerOf());
        }
    }

    @Test
    @DisplayName("a domain outside the vocabulary is refused, naming the known domains")
    void unknownDomainIsRefused() {
        refused(3, "[\"foo\"]", "capabilities.providerOf[0] \"foo\" is not a platform domain (known: threed)");
        refused(3, "[1]", "capabilities.providerOf[0] 1 is not a platform domain (known: threed)");
    }

    @Test
    @DisplayName("a domain declared twice is refused at its second place")
    void duplicateIsRefused() {
        refused(3, "[\"threed\",\"threed\"]", "capabilities.providerOf[1] \"threed\" is declared twice");
    }

    @Test
    @DisplayName("a text instead of a list is refused as not an array")
    void notAListIsRefused() {
        refused(3, "\"threed\"", "capabilities.providerOf must be an array");
    }

    @Test
    @DisplayName("providerOf under schemaVersion 2 is refused with the schema guard")
    void underSchema2IsRefused() {
        refused(2, "[\"threed\"]", "capabilities.providerOf requires \"schemaVersion\": 3 (this manifest is schemaVersion 2)");
    }

    @Test
    @DisplayName("the vocabulary of protocol 2.4 is exactly threed")
    void vocabularyIsThreed() {
        assertEquals(List.of("threed"), Manifest.PROVIDER_DOMAINS);
        assertTrue(Manifest.CAPABILITY_KEYS.contains("providerOf"));
    }
}
