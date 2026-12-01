@extends('templates.front.main')
@section('metainfo')
    <title>E-library | DPG Degree College</title>
    <meta name="description"
        content="E-books, e-journals and other digital resources of DPG Degree College library.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/infrastructure.css">
@endsection

@section('body')
    @php
        $paragraphs = [
            'The library has a collection of about 15,060 books on management, arts, technology and other professional subjects, along with printed and electronic resources such as journals, databases, e-journals and reports.',
            'The library is partially automated using EIIMS software and has 10 computers with internet and LAN access for students and staff. It aims to be a leading knowledge resource centre that meets the information needs of the academic community through proactive information services.',
            'Library hours are Monday to Friday. Reading and consultation is open from 9:00 AM to 2:00 PM, and books are issued and returned from 9:00 AM to 2:30 PM.',
        ];

        $categories = [
            [
                'title' => 'E-books',
                'icon' => 'fa-book-open',
                'links' => [
                    'National Digital Library of India' => 'https://ndl.iitkgp.ac.in/',
                    'e-PG Pathshala' => 'https://epgp.inflibnet.ac.in/',
                    'SWAYAM' => 'https://swayam.gov.in/',
                    'Current Science' => 'https://www.currentscience.ac.in/about.php',
                    'Hindawi Open Access Journals' => 'https://www.hindawi.com/journals/',
                    'NIOS Online Course Material' => 'https://nios.ac.in/online-course-material/vocational-courses.aspx',
                    'e-Gyankosh' => 'https://egyankosh.ac.in/',
                    'Free Technical Books' => 'https://www.freetechbooks.com/',
                    'The Rare Book Room' => 'https://therarebookroom.com/',
                    'MathWorld' => 'https://mathworld.wolfram.com/',
                    'PDF Drive' => 'https://www.pdfdrive.com/',
                    'Free Medical Books' => 'http://freebooks4doctors.com/',
                    'Wikibooks' => 'https://en.wikibooks.org/wiki/Main_Page',
                    'Project Gutenberg' => 'https://www.gutenberg.org/',
                    'E-Books Read' => 'https://www.ebooksread.com/',
                    'Free eBooks' => 'https://www.free-ebooks.net/',
                    'Biographies & Memoirs' => 'http://www.e-booksdirectory.com/listing.php?category=146',
                    'Business & Investing' => 'http://www.e-booksdirectory.com/listing.php?category=118',
                    'Computer Science & Internet' => 'http://www.e-booksdirectory.com/listing.php?category=9',
                    'Engineering & Technology' => 'http://www.e-booksdirectory.com/listing.php?category=73',
                    'Entertainment & Games' => 'http://www.e-booksdirectory.com/listing.php?category=21',
                    'Directory of Open Access Books' => 'http://www.doabooks.org/',
                    'eBooks.com' => 'https://www.ebooks.com/en-in/',
                    'Free Computer Books' => 'http://freecomputerbooks.com/',
                    'Get Free eBooks' => 'http://www.getfreeebooks.com/',
                    'ManyBooks' => 'http://www.manybooks.net/',
                    'The Online Books Page' => 'http://digital.library.upenn.edu/books/',
                ],
            ],
            [
                'title' => 'Audio Books',
                'icon' => 'fa-headphones',
                'links' => [
                    'Audible' => 'http://www.audible.com/t1/PBRP0329WS022409?source_code=PBRP0310WS012709',
                ],
            ],
            [
                'title' => 'E-journals (General)',
                'icon' => 'fa-newspaper',
                'links' => [
                    'J-Gate' => 'https://jgateplus.com/home/',
                    'CIMMYT' => 'http://www.cimmyt.org/',
                    'Cogent OA' => 'https://www.cogentoa.com/',
                    'Cambridge University Press Open Access' => 'http://journals.cambridge.org/action/openAccessContent',
                    'Free Medical Journals' => 'http://www.freemedicaljournals.com/',
                    'Free Online Chemistry Journals' => 'http://www.abc.chemistry.bsu.by/current/fulltext.htm',
                    'Free Scholarly Electronic Journals Webliography' => 'http://www.istl.org/00-fall/internet.html',
                    'Journal of Postgraduate Medicine' => 'http://www.jpgmonline.com/',
                    'MDPI' => 'http://www.mdpi.org/',
                    'Nature Publishing Group Open Access' => 'http://lib.pondiuni.edu.in/nature.php',
                    'Nutrition Bytes' => 'http://escholarship.org/uc/uclabiolchem_nutritionbytes',
                    'OMICS Publishing Group' => 'http://www.omicsonline.org/open-access-journals-list.php',
                    'Open Access Library (OALib)' => 'http://www.oalib.com/',
                    'Open Science Directory' => 'http://www.opensciencedirectory.net/',
                    'Parivartan Quarterly E-Patrika' => 'http://www.parivartanpatrika.in/',
                    'Public Library of Science (PLOS)' => 'http://www.plos.org/',
                    'SAGE Open' => 'http://sgo.sagepub.com/',
                    'Science and Education Publishing' => 'http://www.sciepub.com/portal/journals',
                    'SSRN' => 'http://www.ssrn.com/',
                    'Taylor & Francis Open Journals' => 'http://www.tandfonline.com/page/openaccess/openjournals',
                    'Wiley Open Access' => 'http://www.wileyopenaccess.com/index.html',
                ],
            ],
            [
                'title' => 'E-journals of Botany',
                'icon' => 'fa-seedling',
                'links' => [
                    'Journal of Plant Science and Research' => 'https://www.opensciencepublications.com/journal-of-plant-science-and-research/home-2',
                    'Current Protocols (Wiley)' => 'https://currentprotocols.onlinelibrary.wiley.com/toc/23798068/2019/4/3',
                    'Aquatic Botany' => 'https://www.sciencedirect.com/journal/aquatic-botany',
                    'National Digital Library' => 'https://ndl.iitkgp.ac.in/',
                    'Springer Journal 10658' => 'https://www.springer.com/journal/10658',
                    'International Journal of Botany' => 'https://www.ijb.latticescipub.com/',
                    'BSI Journals' => 'https://bsi.gov.in/page/en/journals',
                    'International Journal of Botany and Research' => 'http://www.tjprc.org/journals/international-journal-of-botany-and-research246',
                    'Botany Journals' => 'https://www.botanyjournals.com/',
                    'Journal of Botany (STM)' => 'http://stmjournals.com/Journal-of-Botany.html',
                ],
            ],
            [
                'title' => 'E-journals of Physics',
                'icon' => 'fa-atom',
                'links' => [
                    'IJCRT' => 'https://ijcrt.org/track.php?r_id=210377',
                    'IJIRT Physics' => 'https://www.ijirt.org/ResearchWork?search=Physics',
                    'IOP Science 2399-6528' => 'https://iopscience.iop.org/journal/2399-6528',
                    'IOP Science 2515-7639' => 'https://iopscience.iop.org/journal/2515-7639',
                    'IOP Science 2515-7655' => 'https://iopscience.iop.org/journal/2515-7655',
                    'IOP Science 1748-9326' => 'https://iopscience.iop.org/journal/1748-9326',
                    'IOP Science 1367-2630' => 'https://iopscience.iop.org/journal/1367-2630',
                    'Journal of Applied Physics (AIP)' => 'https://aip.scitation.org/journal/jap',
                    'Applied Physics Research (CCSE)' => 'https://www.ccsenet.org/journal/index.php/apr',
                ],
            ],
            [
                'title' => 'E-journals of Mathematics',
                'icon' => 'fa-square-root-variable',
                'links' => [
                    'Fzgxjckxxb' => 'https://fzgxjckxxb.org/',
                    'Gradiva Review' => 'http://gradivareview.com/',
                    'Positif Review' => 'http://positifreview.com/',
                    'Journal STD' => 'http://www.journalstd.com/',
                    'Vectron' => 'http://vectron.mathem.pub.ro/apps/',
                    'MDPI Mathematics' => 'https://www.mdpi.com/journal/mathematics',
                ],
            ],
            [
                'title' => 'E-journals of Zoology',
                'icon' => 'fa-paw',
                'links' => [
                    'Journal of Zoology (ZSL)' => 'https://zslpublications.onlinelibrary.wiley.com/journal/14697998',
                    'Basic and Applied Zoology' => 'https://basicandappliedzoology.springeropen.com/',
                    'International Journal of Zoology (Hindawi)' => 'https://www.hindawi.com/journals/ijz/',
                    'TJPRC Journal of Zoology' => 'http://www.tjprc.org/journals/journal-of-zoology',
                    'Frontiers in Zoology' => 'https://frontiersinzoology.biomedcentral.com/',
                    'Zoological Studies' => 'http://zoolstud.sinica.edu.tw/',
                    'Taylor & Francis TNZZ20' => 'https://www.tandfonline.com/journals/tnzz20',
                    'IJIRT Biomedical' => 'https://ijirt.org/ResearchWork?search=Biomedical',
                    'IJLS' => 'https://ijlsci.in/ls/index.php/home/',
                    'AJBLS' => 'https://www.ajbls.com/',
                ],
            ],
            [
                'title' => 'E-journals of Commerce',
                'icon' => 'fa-chart-line',
                'links' => [
                    'Management' => 'http://www.journals4free.com/link.jsp?l=4153351',
                    'Management and Marketing' => 'http://www.journals4free.com/link.jsp?l=23412390',
                    'Journal of Contemporary Management Issues' => 'http://www.journals4free.com/link.jsp?l=20148144',
                    'IIMB Management Review' => 'http://www.journals4free.com/link.jsp?l=18038814',
                    'Journal of Range Management' => 'http://www.journals4free.com/link.jsp?l=2691331',
                    'Pain Research and Management' => 'http://www.journals4free.com/link.jsp?l=4418777',
                    'Journal of Civil Engineering and Management' => 'http://www.journals4free.com/link.jsp?l=7599851',
                    'Research Journal of Business Management' => 'http://www.journals4free.com/link.jsp?l=8010233',
                    'Journal of Internet Banking and Commerce' => 'http://www.journals4free.com/link.jsp?l=24653397',
                    'Research Journal of Commerce and Behavioral Science' => 'http://www.journals4free.com/link.jsp?l=33879891',
                    'Commerce and Management Journals' => 'http://www.journals4free.com/?q=commerce+%26management&x=0&y=0',
                ],
            ],
            [
                'title' => 'E-journals of Arts',
                'icon' => 'fa-palette',
                'links' => [
                    'Indian Council of Historical Research' => 'http://ichr.ac.in/v2/',
                    'Journal of Public Administration (OUP)' => 'https://academic.oup.com/jpart',
                    'Physical Education, Sports and Health' => 'https://www.kheljournal.com/',
                    'Journal of the School of Language, Literature and Culture Studies' => 'https://www.worldcat.org/title/jsl-journal-of-the-school-of-language-literature-and-culture-studies/oclc/56839543',
                    'English Forum (Gauhati University)' => 'https://journals.gauhati.ac.in/eforum',
                    'FORTELL' => 'https://www.fortell.org/',
                    'Geographical Review of India' => 'http://geographicalsocietyofindia.org.in/geographical-review-of-india/',
                    'Annals of NAGI' => 'https://sites.google.com/view/nagiorgin/annals-of-nagi',
                    'The Deccan Geographer' => 'https://www.deccangeographer.com/',
                    'AESS Journals' => 'http://www.aessweb.com/journals/5019',
                    'IJELR' => 'http://www.ijelr.in/',
                    'IJRAR' => 'http://www.ijrar.org',
                    'Indian Journals' => 'https://indianjournals.com/',
                    'JRPS' => 'https://www.jrps.in',
                    'uResearchr' => 'https://www.uresearchr.com',
                    'Psychology and Education' => 'https://psychologyandeducation.net',
                    'Governance (Wiley)' => 'https://onlinelibrary.wiley.com/doi/full/10.1111/gove.12734',
                    'Journal of Democracy' => 'https://www.journalofdemocracy.org/',
                ],
            ],
            [
                'title' => 'Audio and Video Lectures',
                'icon' => 'fa-circle-play',
                'links' => [
                    'SWAYAM Prabha' => 'https://www.swayamprabha.gov.in/index.php/home',
                    'IGNOU e-Gyankosh' => 'https://egyankosh.ac.in/',
                ],
            ],
            [
                'title' => 'Open Educational Resources',
                'icon' => 'fa-lock-open',
                'links' => [
                    'OER Commons' => 'https://www.oercommons.org/',
                ],
            ],
            [
                'title' => 'E-newspapers',
                'icon' => 'fa-newspaper',
                'links' => [
                    'Hindustan (Hindi)' => 'https://epaper.livehindustan.com/',
                    'Dainik Bhaskar' => 'https://ndtv.in/topic/dainik-bhaskar',
                    'Dainik Jagran' => 'http://www.indiapress.org/gen/news.php/Dainik_Jagran/40',
                    'Amar Ujala' => 'https://www.amarujala.com/',
                    'Business Standard' => 'https://www.business-standard.com/',
                    'Employment News' => 'http://employmentnews.gov.in/NewEmp/Home.aspx',
                    'World Newspapers' => 'https://onlinenewspapers.com/index.shtml',
                    'India Press' => 'https://www.indiapress.org/',
                    'Higher Education News in India' => 'http://www.academics-india.com/',
                ],
            ],
            [
                'title' => 'Shodhganga and Digital Libraries',
                'icon' => 'fa-landmark',
                'links' => [
                    'Shodhganga' => 'https://shodhganga.inflibnet.ac.in/',
                    'Consortium for Educational Communication' => 'http://cec.nic.in/',
                    'Library of Congress' => 'http://www.loc.gov/',
                    'NISCAIR Online Periodicals Repository' => 'http://nopr.niscair.res.in/',
                    'Parliament Digital Library' => 'https://eparlib.sansad.in/',
                    'UNESCO Library' => 'http://www.unesco.org/library/',
                    'Virtual Library' => 'http://www.vlib.org/',
                    'World Digital Library' => 'http://www.wdl.org/',
                ],
            ],
            [
                'title' => 'E-reference',
                'icon' => 'fa-spell-check',
                'links' => [
                    'Cambridge Dictionary' => 'http://www.dictionary.cambridge.org/',
                    'OneLook Dictionaries' => 'http://www.onelook.com/',
                    'Sahapedia' => 'http://www.sahapedia.org/',
                    'Scholarpedia' => 'http://www.scholarpedia.org/',
                    'eHealth' => 'https://ehealth.eletsonline.com/',
                ],
            ],
            [
                'title' => 'Useful Websites',
                'icon' => 'fa-globe',
                'links' => [
                    'Civil Service India' => 'https://www.civilserviceindia.com/',
                ],
            ],
        ];

        $sidebar = [
            ['route' => 'ClassRooms', 'label' => 'Class Rooms'],
            ['route' => 'ComputerLab', 'label' => 'Computer Lab'],
            ['route' => 'Library', 'label' => 'Library'],
            ['route' => 'ELibrary', 'label' => 'E-library'],
            ['route' => 'ScienceArtsLab', 'label' => 'Science & Arts Lab'],
            ['route' => 'Sports', 'label' => 'Sports'],
            ['route' => 'InnovativeLaboratories', 'label' => 'Innovative Laboratories'],
            ['route' => 'TransportFacilities', 'label' => 'Transport Facilities'],
            ['route' => 'MedicalFacilities', 'label' => 'Medical Facilities'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="E-library" 
       pagedesc="E-books, e-journals and other digital resources of DPG Degree College library." 
       pointOneText="Approved by"
       pointOneHighlightText="UGC"
       pointTwoText="Affiliated to"
       pointTwoHighlightText="MDU (Rohtak)"
       pointThreeText="Accredited with"
       pointThreeHighlightText="Grade 'A' by NAAC"
       imgurl="/assets/front/imgs/about-us/about-us.jpg"
       imgpoints="15000+"
       imgheading="Alumni building careers across India"
    />

        <section class="co-section">
            <div class="container">
                <div class="row g-5">

                    <div class="col-lg-9">

                        <div class="vac-block">
                            <div class="vac-block__head">
                                <span class="ico"><i class="fa-solid fa-laptop-file" aria-hidden="true"></i></span>
                                <h3>E-library</h3>
                            </div>

                            <div class="inf-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                        </div>

                        <div class="vac-block">
                            <div class="vac-block__head">
                                <span class="ico"><i class="fa-solid fa-link" aria-hidden="true"></i></span>
                                <h3>Digital Resources</h3>
                                <em>{{ count($categories) }}</em>
                            </div>

                            @foreach ($categories as $category)
                                <details class="inf-acc" @if ($loop->first) open @endif>
                                    <summary>
                                        <i class="fa-solid {{ $category['icon'] }}" aria-hidden="true"></i>
                                        <span>{{ $category['title'] }}</span>
                                        <em>{{ count($category['links']) }}</em>
                                    </summary>

                                    <ul>
                                        @foreach ($category['links'] as $name => $url)
                                            <li>
                                                <a href="{{ $url }}" target="_blank" rel="noopener">
                                                    <span>{{ $name }}</span>
                                                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </details>
                            @endforeach
                        </div>

                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">Infrastructure</h2>
                            <ul class="co-side__list">
                                @foreach ($sidebar as $item)
                                    <li>
                                        <a href="{{ route($item['route']) }}"
                                            class="{{ request()->routeIs($item['route']) ? 'active' : '' }}">
                                            <i class="fa-solid fa-angles-right" aria-hidden="true"></i>
                                            <span>{{ $item['label'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </aside>
                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection