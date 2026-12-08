<?php

namespace Tests\Unit;

use App\Support\SiteName;
use PHPUnit\Framework\TestCase;

class SiteNameTest extends TestCase
{
    public function test_it_splits_a_name_whose_scripts_run_together(): void
    {
        // The real setting: no space between ")" and the first Arabic letter.
        $this->assertSame(
            ['latin' => 'Al-Noor Moskeija (ANY)', 'arabic' => 'مسجد النور'],
            SiteName::parts('Al-Noor Moskeija (ANY)مسجد النور')
        );
    }

    public function test_it_splits_a_name_with_a_space_between_the_scripts(): void
    {
        $this->assertSame(
            ['latin' => 'Al-Noor mosque Masjid (ANY)', 'arabic' => 'المسجد'],
            SiteName::parts('Al-Noor mosque Masjid (ANY) المسجد')
        );
    }

    public function test_a_name_in_one_script_keeps_its_whole_self(): void
    {
        $this->assertSame(['latin' => 'Plain English Mosque', 'arabic' => null], SiteName::parts('Plain English Mosque'));
        $this->assertSame(['latin' => null, 'arabic' => 'مسجد النور'], SiteName::parts('مسجد النور'));
    }

    public function test_latin_on_both_sides_of_the_arabic_stays_with_the_latin(): void
    {
        // Neither script may lose a piece of itself to the other.
        $this->assertSame(
            ['latin' => 'Masjid al-Noor Centre', 'arabic' => 'النور'],
            SiteName::parts('Masjid al-Noor النور Centre')
        );
    }

    public function test_punctuation_left_dangling_by_the_split_is_dropped(): void
    {
        // A heading ending in a lone dash is the seam showing.
        $this->assertSame(
            ['latin' => 'Al-Noor Mosque', 'arabic' => 'مسجد'],
            SiteName::parts('Al-Noor Mosque — مسجد')
        );
    }

    public function test_an_empty_name_yields_nothing_rather_than_empty_strings(): void
    {
        $this->assertSame(['latin' => null, 'arabic' => null], SiteName::parts('   '));
        $this->assertSame(['latin' => null, 'arabic' => null], SiteName::parts(null));
    }
}
