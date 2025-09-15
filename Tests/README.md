# GSB Public Frontend Tests

Dieses Verzeichnis enthält die Unit-Tests für die `gsb_public_frontend` Extension.

## Teststruktur

Die Tests sind nach der TYPO3 Testing Framework Konvention organisiert:

```text
Tests/
├── UnitTestsBootstrap.php
├── UnitTests.xml
└── Unit/
    └── EventListener/
        └── TrademarkDataTest.php
```

## Testausführung

### Alle Tests der Extension ausführen

```bash
ddev exec vendor/bin/phpunit _packages/gsb_public_frontend/Tests/Unit/ --testdox
```

### Einzelne Testklassen ausführen

```bash
ddev exec vendor/bin/phpunit _packages/gsb_public_frontend/Tests/Unit/EventListener/TrademarkDataTest.php --testdox
```

### Mit Code Coverage

```bash
ddev exec vendor/bin/phpunit _packages/gsb_public_frontend/Tests/Unit/ --coverage-html Tests/_output
```

### Mit der lokalen UnitTests.xml

```bash
cd _packages/gsb_public_frontend
ddev exec vendor/bin/phpunit Tests/UnitTests.xml --testdox --coverage-text
```

## Testabdeckung

Die Tests decken folgende Bereiche ab:

### EventListener Tests

- **TrademarkDataTest**: Testet die TrademarkData-Klasse, die Trademark-Logo und -Text für das public Frontend bereitstellt
  - **Strukturelle Tests**: Klasseninstanziierung, Methodensignaturen, Konstruktor-Parameter, Namespace, Finalität
  - **Funktionale Tests**: SVG-Content-Generierung, Event-Handling, Wertüberschreibung
  - **Spezifische Tests**: Public Frontend-spezifische SVG-Eigenschaften (Eagle-ViewBox, Flag-Farben, Text-Element)

## Testdetails

### TrademarkDataTest

Die `TrademarkData`-Klasse ist ein Event Listener, der Trademark-Logo und -Text für das public Frontend bereitstellt. Sie überschreibt die Standard-Trademark-Daten mit spezifischen SVG-Inhalten:

- **Logo**: Bundesadler-SVG mit spezifischer ViewBox (0 15 60 30), clip-path und schwarze Flagge
- **Text**: SVG-Text-Element mit "GSB" Inhalt und spezifischen Dimensionen (105x60)

Die Tests überprüfen:

- Korrekte Klassenstruktur und Methodensignaturen
- SVG-Content-Generierung für beide Event-Typen
- Überschreibung bestehender Event-Werte
- Public Frontend-spezifische Eigenschaften der SVG-Inhalte

### Unterschiede zum Private Frontend

Die Public Frontend Extension unterscheidet sich vom Private Frontend in folgenden Punkten:

#### Logo-SVG

- **ViewBox**: `0 15 60 30` (vs. `0 0 23.35 21.78` im Private Frontend)
- **Clip-Path**: Verwendet `<g clip-path="url(#clip0_3067_15379)">`
- **Path-Attribute**: Verwendet `fill-rule="evenodd" clip-rule="evenodd"`
- **Flag-Farben**: Alle drei Streifen sind schwarz (vs. schwarz-rot-gold im Private Frontend)

#### Text-SVG

- **Dimensionen**: 105x60 (vs. 105x32 im Private Frontend)
- **Text-Element**: Verwendet `<text>` Element mit "GSB" Inhalt (vs. path-basierter Text im Private Frontend)
- **Styling**: Zentrierte Positionierung mit Arial-Schriftart

## Wichtige Hinweise

1. **Singleton Reset**: Alle Tests verwenden `$resetSingletonInstances = true` um Singleton-Probleme zu vermeiden
2. **Return Types**: Alle Testmethoden haben explizite `void` Return Types
3. **PHPUnit Attributes**: Verwenden `#[Test]` und `#[TestDox]` statt DocBlock-Annotationen
4. **Event Testing**: Tests verwenden echte Event-Objekte und überprüfen deren Werte nach Methodenaufrufen
5. **SVG Validation**: Tests überprüfen spezifische SVG-Attribute und -Inhalte für das public Frontend
6. **Frontend-Spezifika**: Tests unterscheiden zwischen public und private Frontend-Eigenschaften
