<?php

namespace App\Services;

class CategoryService
{
    public const DDC_CATEGORIES = [
        "000 Computer science, knowledge & systems",
        "010 Bibliographies",
        "020 Library & information sciences",
        "030 Encyclopedias & books of facts",
        "040 [Unassigned]",
        "050 Magazines, journals & serials",
        "060 Associations, organizations & museums",
        "070 News media, journalism & publishing",
        "080 Quotations",
        "090 Manuscripts & rare books",
        "100 Philosophy",
        "110 Metaphysics",
        "120 Epistemology",
        "130 Parapsychology & occultism",
        "140 Philosophical schools of thought",
        "150 Psychology",
        "160 Logic",
        "170 Ethics",
        "180 Ancient, medieval & eastern philosophy",
        "190 Modern western philosophy",
        "200 Religion",
        "210 Philosophy & theory of religion",
        "220 The Bible",
        "230 Christianity & Christian theology",
        "240 Christian practice & observance",
        "250 Christian pastoral practice & religious orders",
        "260 Christian organization, social work & worship",
        "270 History of Christianity",
        "280 Christian denominations",
        "290 Other religions",
        "300 Social sciences, sociology & anthropology",
        "310 Statistics",
        "320 Political science",
        "330 Economics",
        "340 Law",
        "350 Public administration & military science",
        "360 Social problems & social services",
        "370 Education",
        "380 Commerce, communications & transportation",
        "390 Customs, etiquette & folklore",
        "400 Language",
        "410 Linguistics",
        "420 English & Old English languages",
        "430 German & related languages",
        "440 French & related languages",
        "450 Italian, Romanian & related languages",
        "460 Spanish & Portuguese languages",
        "470 Latin & Italic languages",
        "480 Classical & modern Greek languages",
        "490 Other languages",
        "500 Science",
        "510 Mathematics",
        "520 Astronomy",
        "530 Physics",
        "540 Chemistry",
        "550 Earth sciences & geology",
        "560 Fossils & prehistoric life",
        "570 Life sciences; biology",
        "580 Plants (Botany)",
        "590 Animals (Zoology)",
        "600 Technology",
        "610 Medicine & health",
        "620 Engineering",
        "630 Agriculture",
        "640 Home & family management",
        "650 Management & public relations",
        "660 Chemical engineering",
        "670 Manufacturing",
        "680 Manufacture for specific uses",
        "690 Building & construction",
        "700 Arts",
        "710 Landscaping & area planning",
        "720 Architecture",
        "730 Sculpture, ceramics & metalwork",
        "740 Drawing & decorative arts",
        "750 Painting",
        "760 Graphic arts",
        "770 Photography & computer art",
        "780 Music",
        "790 Sports, games & entertainment",
        "800 Literature, rhetoric & criticism",
        "810 American literature in English",
        "820 English & Old English literatures",
        "830 German & related literatures",
        "840 French & related literatures",
        "850 Italian, Romanian & related literatures",
        "860 Spanish & Portuguese literatures",
        "870 Latin & Italic literatures",
        "880 Classical & modern Greek literatures",
        "890 Other literatures",
        "900 History",
        "910 Geography & travel",
        "920 Biography & genealogy",
        "930 History of ancient world (to ca. 499)",
        "940 History of Europe",
        "950 History of Asia",
        "960 History of Africa",
        "970 History of North America",
        "980 History of South America",
        "990 History of other areas"
    ];

    public static function mapCategory(?string $input): string
    {
        if (empty($input)) {
            return 'Uncategorized';
        }

        $input = trim($input);

        // Smart mapping for legacy categories
        $legacyMapping = [
            "Fiction" => "800 Literature, rhetoric & criticism",
            "Non-Fiction" => "000 Computer science, knowledge & systems",
            "Fantasy" => "800 Literature, rhetoric & criticism",
            "Science Fiction" => "800 Literature, rhetoric & criticism",
            "Mystery & Thriller" => "800 Literature, rhetoric & criticism",
            "Romance" => "800 Literature, rhetoric & criticism",
            "Horror" => "800 Literature, rhetoric & criticism",
            "Historical Fiction" => "800 Literature, rhetoric & criticism",
            "Young Adult" => "800 Literature, rhetoric & criticism",
            "Children" => "800 Literature, rhetoric & criticism",
            "Poetry" => "800 Literature, rhetoric & criticism",
            "Drama" => "800 Literature, rhetoric & criticism",
            "Comics & Graphic Novels" => "700 Arts",
            "Mathematics" => "510 Mathematics",
            "Science" => "500 Science",
            "Physics" => "530 Physics",
            "Chemistry" => "540 Chemistry",
            "Biology" => "570 Life sciences; biology",
            "Computer Science" => "000 Computer science, knowledge & systems",
            "Information Technology" => "000 Computer science, knowledge & systems",
            "Engineering" => "620 Engineering",
            "Medicine" => "610 Medicine & health",
            "Nursing" => "610 Medicine & health",
            "Psychology" => "150 Psychology",
            "Sociology" => "300 Social sciences, sociology & anthropology",
            "Economics" => "330 Economics",
            "Business" => "650 Management & public relations",
            "Accounting" => "650 Management & public relations",
            "Law" => "340 Law",
            "Political Science" => "320 Political science",
            "Education" => "370 Education",
            "Agriculture" => "630 Agriculture",
            "Agriculture ni Ma'am" => "630 Agriculture",
            "History" => "900 History",
            "Philosophy" => "100 Philosophy",
            "Religion & Spirituality" => "200 Religion",
            "Languages & Linguistics" => "400 Language",
            "Art & Design" => "700 Arts",
            "Music" => "780 Music",
            "Self-Help" => "150 Psychology",
            "Health & Wellness" => "610 Medicine & health",
            "Travel" => "910 Geography & travel",
            "Cookbooks" => "640 Home & family management",
            "Reference" => "030 Encyclopedias & books of facts",
            "Encyclopedia" => "030 Encyclopedias & books of facts",
            "Dictionary" => "400 Language"
        ];

        // Case-insensitive check for legacy mapping
        foreach ($legacyMapping as $legacy => $ddc) {
            if (strcasecmp($legacy, $input) === 0) {
                return $ddc;
            }
        }

        // If it starts with 3 digits, try to find a match
        if (preg_match('/^(\d{3})/', $input, $matches)) {
            $code = $matches[1];
            foreach (self::DDC_CATEGORIES as $category) {
                if (str_starts_with($category, $code)) {
                    return $category;
                }
            }
        }

        // Return original if no mapping found
        return $input;
    }
}
