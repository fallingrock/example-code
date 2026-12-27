<!DOCTYPE HTML PUBLIC '-//IETF//DTD HTML 2.0//EN'>
<HTML lang="en">
<HEAD>
    <TITLE>CPFA0A9 - Object not found</TITLE>
    <style>
        a {
            color: #7790F0
        }

        a:visited,
        a:link {
            text-decoration: underline;
        }

        .blue {
            color: #7790F0;
        }

        .green {
            color: lime;
        }

        .white {
            color: white;
        }
    </style>
    <script src='https://code.jquery.com/jquery-4.1.0.min.js'></script>
    <script>
        $(function () {
            $('.requestedPath').text(window.location.pathname);

            const now = new Date();

            const userLanguage = navigator.language;
            const date = now.toLocaleDateString(userLanguage, {
                year: '2-digit',
                month: '2-digit',
                day: '2-digit'
            });

            const time = now.toLocaleTimeString(userLanguage, {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            });

            $('#displayDate').text(date);
            $('#displayTime').text(time);
        })
    </script>

</HEAD>
<BODY style="font-family: monospace; font-size: 12pt">
<noscript>This page requires JavsScript for the full experience</noscript>
<br/>
<table border="1" align="center">
    <tr>
        <td bgcolor="black">
<pre><span class="white">                         Additional Message Information</span>
<span class="green"">
 Message ID . . . . . . :   CPFA0A9       Severity . . . . . . . :   40
 Message type . . . . . :   Escape
 Date sent  . . . . . . :   <span id="displayDate"></span>      Time sent  . . . . . . :   <span id="displayTime"></span>

 Message . . . . :   Object not found.  Object is <span class='requestedPath'></span>.
 Cause . . . . . :   Object <span class='requestedPath'></span>, or a directory in the object path,
   could not be found, or its type cannot be resolved by this function.
 Recovery  . . . :   Correct the name or specify an object of the correct type.
   To determine if the object exists, use the  Work with Object Links (WRKLNK)
   command. If the name exists, check the type of the object. If the name
   contains symbolic link objects, ensure the path names they resolve to exist.
    Retry the operation.






<span class="white">                                                                         Bottom </span>

 <a class='blue' href="https://archive.midrange.com/search-all/index.htm">Press Enter to continue.</a>

 <span class='blue'><a href="/">F3=Exit</a>   <a href="javascript:window.print();">F6=Print</a>  F9=Display message details
 F10=Display messages in job log   <a href='/'>F12=Cancel</a>   F21=Select assistance level</span>
                                                                                </pre>
        </td>
    </tr>
</table>
</body>
</html>
