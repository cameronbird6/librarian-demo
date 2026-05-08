<?php

namespace Database\Seeders;

use App\Models\Campaign;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $campaign = Campaign::factory()->create([
            'name' => 'Ashfall Horizon',
            'premise' => 'A frontier campaign where rival factions and old powers race to control relics beneath Emberwatch.',
        ]);

        $sessions = [
            [
                'source' => 'session-001',
                'content' => <<<'TEXT'
Session 1 opened at Emberwatch, a mining city built around a dormant caldera. The party met Marshal Tamsin Voss at the Brass Lantern and accepted a contract to investigate disappearing supply caravans on the Glassroad. They traveled with Lady Mirel, a scholar from the Cinder Collegium, and reached the basalt switchbacks near Gloamfen by dusk. At the first ambush site they found wagon axles melted from inside out, no bandit tracks, and a repeated chalk sigil carved into stone mile markers. Joryn Pike, a half-elf scout, recognized the pattern from old smuggler routes tied to the Ashen Banner.

At a shattered waystation the party discovered journals from Brother Caldus, a chapel keeper who described hearing "voices in the slag" after moonrise. The group recovered a brass reliquary marked with the same sigil and a map pointing toward Blackglass Hollow. During a night watch, Kett the warlock saw pale lights moving under cooled lava crust and reported whispers naming Lady Mirel directly. By dawn, the group agreed someone in Emberwatch was feeding route data to outside forces.

Back in Emberwatch, Marshal Voss paid half and asked for discretion. Lady Mirel insisted the reliquary belonged to pre-cataclysm wardens and warned that opening it without proper rites could wake buried constructs. The party chose to keep the reliquary sealed, but rumors spread anyway when dockworkers saw the object at the market stairs. Session notes flagged recurring entities: Lady Mirel, Marshal Voss, Joryn Pike, Emberwatch, Gloamfen, Blackglass Hollow, Ashen Banner, and the Cinder Collegium.
TEXT,
            ],
            [
                'source' => 'session-002',
                'content' => <<<'TEXT'
Session 2 began with the party tracing chalk sigils through Emberwatch's lower cisterns. Joryn Pike led them through maintenance tunnels into the old ash drains beneath the Cinder Collegium. There they intercepted an exchange between Ashen Banner quartermasters and a masked broker called the Sable Broker, who promised "keys from Blackglass Hollow" in return for route ledgers. Lady Mirel recognized one ledger seal as a copy of Marshal Voss's office stamp, implying internal compromise rather than random raids.

Pursuit pushed the group toward Gloamfen where sulfur fog concealed sinkholes and old ward stones. Brother Caldus, now visibly sleep-deprived, claimed he had started writing in a language he did not know. He handed over pages filled with mirrored references to Emberwatch gate rotations, then begged the party to burn them. Instead, the party packed the pages for study and followed wagon ruts to a collapsed shrine near Hollowfall Bridge. Beneath the shrine they found a dormant obsidian sentinel ringed by melted silver prayer chains and fresh lamp oil.

The party avoided waking the sentinel and staged an ambush for returning smugglers. During the fight, a lieutenant called the party by name and accused Lady Mirel of hiding "the second key." Captured papers linked the Ashen Banner to planned strikes on Emberwatch granaries timed to a lunar eclipse. Session notes reinforced recurring nodes: Lady Mirel, Marshal Voss, Brother Caldus, Joryn Pike, Emberwatch, Gloamfen, Hollowfall Bridge, Blackglass Hollow, Ashen Banner, and Cinder Collegium archives.
TEXT,
            ],
            [
                'source' => 'session-003',
                'content' => <<<'TEXT'
Session 3 opened with emergency bells in Emberwatch after coordinated fires hit the grain terraces. Marshal Voss deputized the party to secure the north lift while Lady Mirel and Brother Caldus translated the mirrored pages recovered near Gloamfen. The text described a "hinge vault" under Blackglass Hollow that required two reliquary keys and a spoken ward phrase. Joryn Pike discovered the Ashen Banner intended to trigger the vault while the city guard was stretched thin by fire response.

The party raced through the lava tubes to Blackglass Hollow and reached the hinge vault before the Sable Broker completed the rite. Inside, obsidian sentinels awakened and attacked everyone nearby, including Ashen Banner raiders. During the chaos, Lady Mirel revealed she had hidden the second key in Emberwatch's Chapel of Cinders after the Collegium refused to fund containment. Brother Caldus used his involuntary script as a counter-chant, buying time for Kett to shatter one control prism while the fighter pinned the Sable Broker at the vault threshold.

The session ended with partial containment: the vault sealed but unstable, several sentinels still active in deep tunnels, and proof that Emberwatch officials had sold schedules to the Ashen Banner. Marshal Voss survived and promised arrests, though trust in city leadership dropped sharply. The campaign now tracks recurring factions and locations for continuity: Emberwatch, Blackglass Hollow, Gloamfen, Cinder Collegium, Chapel of Cinders, Ashen Banner, plus recurring NPCs Lady Mirel, Marshal Voss, Brother Caldus, Joryn Pike, and the Sable Broker.
TEXT,
            ],
        ];

        foreach ($sessions as $session) {
            $campaign->kb()->ingest($session['content'], $session['source']);
        }

        try {
            $campaign->kb()->compile();
        } catch (\Throwable) {
            // Keep seeding deterministic even when external LLM compilation is unavailable.
        }
    }
}
